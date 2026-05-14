<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorAuthService
{
    protected Google2FA $google2fa;
    
    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }
    
    public function generateSecret(): string
    {
        return $this->google2fa->generateSecretKey();
    }
    
    public function getQRCodeUrl(User $user): string
    {
        $company = $user->companies()->first();
        $companyName = $company ? $company->name : 'JAY ERP';
        
        return $this->google2fa->getQRCodeUrl(
            config('app.name', 'JAY ERP'),
            $companyName . ' - ' . $user->email,
            $user->two_factor_secret
        );
    }
    
    public function verify(string $secret, string $code): bool
    {
        return $this->google2fa->verifyKey($secret, $code);
    }
    
    public function enable(User $user, string $secret, string $code): bool
    {
        if ($this->verify($secret, $code)) {
            $user->update([
                'two_factor_secret' => $secret,
                'two_factor_enabled' => true,
            ]);
            
            app(SecurityAuditService::class)->log2FAEnabled($user, session('active_company_id'));
            
            return true;
        }
        
        return false;
    }
    
    public function disable(User $user, string $password): bool
    {
        if (Hash::check($password, $user->password)) {
            $user->update([
                'two_factor_secret' => null,
                'two_factor_enabled' => false,
            ]);
            
            app(SecurityAuditService::class)->log2FADisabled($user, session('active_company_id'));
            
            return true;
        }
        
        return false;
    }
    
    public function verifyWithBackupCodes(User $user, string $code): bool
    {
        // Check regular 2FA code
        if ($user->two_factor_secret && $this->verify($user->two_factor_secret, $code)) {
            return true;
        }
        
        // Check backup codes
        $backupCodes = $user->backup_codes ?? [];
        foreach ($backupCodes as $index => $hash) {
            if (hash_equals($hash, $code) && $code) {
                unset($backupCodes[$index]);
                $user->update(['backup_codes' => array_values($backupCodes)]);
                return true;
            }
        }
        
        return false;
    }
    
    public function generateBackupCodes(User $user, int $count = 10): array
    {
        $codes = [];
        
        for ($i = 0; $i < $count; $i++) {
            $codes[] = strtoupper($this->generateBackupCode());
        }
        
        // Hash the codes before storing
        $hashedCodes = array_map(function ($code) {
            return hash('sha256', $code);
        }, $codes);
        
        $user->update(['backup_codes' => $hashedCodes]);
        
        return $codes;
    }
    
    protected function generateBackupCode(): string
    {
        return bin2hex(random_bytes(4));
    }
    
    public function isEnabled(User $user): bool
    {
        return $user->two_factor_enabled ?? false;
    }
}