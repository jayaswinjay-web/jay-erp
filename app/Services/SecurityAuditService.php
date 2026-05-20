<?php

namespace App\Services;

use App\Models\User;
use App\Models\Company;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SecurityAuditService
{
    protected const EVENT_LOGIN = 'login';
    protected const EVENT_LOGOUT = 'logout';
    protected const EVENT_LOGIN_FAILED = 'login_failed';
    protected const EVENT_PASSWORD_CHANGED = 'password_changed';
    protected const EVENT_PASSWORD_RESET = 'password_reset';
    protected const EVENT_2FA_ENABLED = '2fa_enabled';
    protected const EVENT_2FA_DISABLED = '2fa_disabled';
    protected const EVENT_DATA_EXPORTED = 'data_exported';
    protected const EVENT_DATA_IMPORTED = 'data_imported';
    protected const EVENT_SETTINGS_CHANGED = 'settings_changed';
    protected const EVENT_ROLE_CHANGED = 'role_changed';
    protected const EVENT_PERMISSION_DENIED = 'permission_denied';
    protected const EVENT_SUSPICIOUS_ACTIVITY = 'suspicious_activity';
    protected const EVENT_COMPANY_CREATED = 'company_created';
    protected const EVENT_COMPANY_DELETED = 'company_deleted';
    protected const EVENT_USER_INVITED = 'user_invited';
    protected const EVENT_USER_REMOVED = 'user_removed';

    public function logLogin(User $user, string $companyId = null): void
    {
        $this->log(self::EVENT_LOGIN, $user->id, $companyId, [
            'email' => $user->email,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function logLogout(User $user, string $companyId = null): void
    {
        $this->log(self::EVENT_LOGOUT, $user->id, $companyId, [
            'email' => $user->email,
        ]);
    }

    public function logLoginFailed(string $email): void
    {
        $this->log(self::EVENT_LOGIN_FAILED, null, null, [
            'email' => $email,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function logPasswordChanged(User $user, string $companyId = null): void
    {
        $this->log(self::EVENT_PASSWORD_CHANGED, $user->id, $companyId, [
            'email' => $user->email,
        ]);
    }

    public function logPermissionDenied(User $user, string $permission, string $resource = null, string $companyId = null): void
    {
        $this->log(self::EVENT_PERMISSION_DENIED, $user->id, $companyId, [
            'permission' => $permission,
            'resource' => $resource,
            'ip_address' => request()->ip(),
        ]);
    }

    public function logSuspiciousActivity(User $user, string $description, string $companyId = null): void
    {
        $this->log(self::EVENT_SUSPICIOUS_ACTIVITY, $user->id, $companyId, [
            'description' => $description,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function logDataExported(User $user, string $dataType, int $recordCount, string $companyId = null): void
    {
        $this->log(self::EVENT_DATA_EXPORTED, $user->id, $companyId, [
            'data_type' => $dataType,
            'record_count' => $recordCount,
        ]);
    }

    public function log(string $event, ?string $userId, ?string $companyId, array $metadata = []): void
    {
        $companyId = $companyId ?? session('active_company_id');
        
        try {
            DB::table('security_audit_logs')->insert([
                'ulid' => \Ulid::generate(),
                'event' => $event,
                'user_id' => $userId,
                'company_id' => $companyId,
                'ip_address' => $metadata['ip_address'] ?? request()->ip(),
                'user_agent' => $metadata['user_agent'] ?? request()->userAgent(),
                'metadata' => json_encode(array_diff_key($metadata, ['ip_address' => '', 'user_agent' => ''])),
                'created_at' => now(),
            ]);
        } catch (\Exception $e) {
            // Log silently - don't break the application
        }
    }

    public function getAuditLogs(string $companyId = null, array $filters = [], int $perPage = 50)
    {
        $companyId = $companyId ?? session('active_company_id');
        
        $query = DB::table('security_audit_logs')
            ->where('company_id', $companyId);
        
        if (!empty($filters['event'])) {
            $query->where('event', $filters['event']);
        }
        
        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }
        
        if (!empty($filters['start_date'])) {
            $query->where('created_at', '>=', $filters['start_date']);
        }
        
        if (!empty($filters['end_date'])) {
            $query->where('created_at', '<=', $filters['end_date']);
        }
        
        if (!empty($filters['ip_address'])) {
            $query->where('ip_address', 'like', '%' . $filters['ip_address'] . '%');
        }
        
        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function getSecurityScore(string $companyId): array
    {
        $companyId = $companyId ?? session('active_company_id');
        
        $totalEvents = DB::table('security_audit_logs')
            ->where('company_id', $companyId)
            ->count();
        
        $failedLogins = DB::table('security_audit_logs')
            ->where('company_id', $companyId)
            ->where('event', self::EVENT_LOGIN_FAILED)
            ->where('created_at', '>=', now()->subDays(30))
            ->count();
        
        $permissionDenied = DB::table('security_audit_logs')
            ->where('company_id', $companyId)
            ->where('event', self::EVENT_PERMISSION_DENIED)
            ->where('created_at', '>=', now()->subDays(30))
            ->count();
        
        $suspiciousActivity = DB::table('security_audit_logs')
            ->where('company_id', $companyId)
            ->where('event', self::EVENT_SUSPICIOUS_ACTIVITY)
            ->where('created_at', '>=', now()->subDays(30))
            ->count();
        
        // Calculate security score (100 = perfect, 0 = poor)
        $score = 100;
        $score -= min(30, $failedLogins * 2); // Failed logins reduce score
        $score -= min(30, $permissionDenied * 3); // Permission denied reduce score
        $score -= min(40, $suspiciousActivity * 10); // Suspicious activity heavily reduces
        
        return [
            'score' => max(0, $score),
            'total_events' => $totalEvents,
            'failed_logins_30d' => $failedLogins,
            'permission_denied_30d' => $permissionDenied,
            'suspicious_activity_30d' => $suspiciousActivity,
            'recommendations' => $this->getSecurityRecommendations($score, $failedLogins, $permissionDenied, $suspiciousActivity),
        ];
    }

    protected function getSecurityRecommendations(int $score, int $failedLogins, int $permissionDenied, int $suspiciousActivity): array
    {
        $recommendations = [];
        
        if ($score < 50) {
            $recommendations[] = 'Critical: Enable two-factor authentication for all users';
        }
        
        if ($suspiciousActivity > 0) {
            $recommendations[] = 'Review suspicious activity logs immediately';
        }
        
        if ($failedLogins > 10) {
            $recommendations[] = 'Consider implementing account lockout after multiple failed login attempts';
        }
        
        if ($permissionDenied > 20) {
            $recommendations[] = 'Review user roles and permissions';
        }
        
        if (empty($recommendations)) {
            $recommendations[] = 'Security posture looks good. Continue monitoring.';
        }
        
        return $recommendations;
    }

    public function getLoginHistory(string $companyId = null, int $perPage = 20)
    {
        $companyId = $companyId ?? session('active_company_id');
        
        return DB::table('security_audit_logs')
            ->where('company_id', $companyId)
            ->whereIn('event', [self::EVENT_LOGIN, self::EVENT_LOGOUT])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function getActiveSessions(string $companyId = null)
    {
        $companyId = $companyId ?? session('active_company_id');
        
        // Get unique logins in the last 24 hours
        return DB::table('security_audit_logs')
            ->select('user_id', 'ip_address', 'user_agent', 'created_at')
            ->where('company_id', $companyId)
            ->where('event', self::EVENT_LOGIN)
            ->where('created_at', '>=', now()->subHours(24))
            ->distinct()
            ->get();
    }

    public function detectAnomalies(string $companyId = null): array
    {
        $companyId = $companyId ?? session('active_company_id');
        
        $anomalies = [];
        
        // Check for multiple failed logins from different IPs
        $failedLogins = DB::table('security_audit_logs')
            ->select('user_id', DB::raw('COUNT(DISTINCT ip_address) as ip_count'))
            ->where('company_id', $companyId)
            ->where('event', self::EVENT_LOGIN_FAILED)
            ->where('created_at', '>=', now()->subHours(24))
            ->groupBy('user_id')
            ->having('ip_count', '>', 3)
            ->get();
        
        if ($failedLogins->count() > 0) {
            $anomalies[] = [
                'type' => 'multiple_failed_logins',
                'severity' => 'high',
                'description' => 'Multiple users with failed login attempts from different IPs',
                'data' => $failedLogins,
            ];
        }
        
        // Check for unusual activity patterns
        $unusualIps = DB::table('security_audit_logs')
            ->select('user_id', DB::raw('COUNT(DISTINCT ip_address) as ip_count'))
            ->where('company_id', $companyId)
            ->where('event', self::EVENT_LOGIN)
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('user_id')
            ->having('ip_count', '>', 5)
            ->get();
        
        if ($unusualIps->count() > 0) {
            $anomalies[] = [
                'type' => 'unusual_login_locations',
                'severity' => 'medium',
                'description' => 'Users logging in from many different locations',
                'data' => $unusualIps,
            ];
        }
        
        return $anomalies;
    }
}