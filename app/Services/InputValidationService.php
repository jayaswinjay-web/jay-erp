<?php

namespace App\Services;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class InputValidationService
{
    protected $rules = [];
    protected $messages = [];
    protected $customAttributes = [];
    
    // SQL injection patterns
    protected $sqlInjectionPatterns = [
        '/(\b(SELECT|INSERT|UPDATE|DELETE|DROP|UNION|ALTER|CREATE|TRUNCATE)\b)/i',
        '/(\-\-|\#)/',
        '/(\/\*|\*\/)/',
        '/(xp_|sp_|exec|execute)/i',
    ];
    
    // XSS patterns
    protected $xssPatterns = [
        '/<script\b[^>]*>/i',
        '/javascript:/i',
        '/on(error|click|load|focus|blur|change|submit|reset|select|keydown|keyup|mouse)/i',
        '/<iframe/i',
        '/<object/i',
        '/<embed/i',
        '/<applet/i',
        '/<link/i',
        '/<body/i',
        '/<img[^>]+on/i',
    ];
    
    // Command injection patterns
    protected $commandInjectionPatterns = [
        '/[;&|`$]/',
        '/\b(rm|cat|ls|chmod|chown|wget|curl|nc|netcat)\b/i',
        '/\(\)/',
        '/\$\(/',
        '/`.*`/',
    ];

    public function sanitizeInput(array $inputs): array
    {
        $sanitized = [];
        
        foreach ($inputs as $key => $value) {
            if (is_array($value)) {
                $sanitized[$key] = $this->sanitizeInput($value);
            } elseif (is_string($value)) {
                $sanitized[$key] = $this->sanitizeString($value);
            } else {
                $sanitized[$key] = $value;
            }
        }
        
        return $sanitized;
    }

    public function sanitizeString(string $value): string
    {
        // Remove null bytes
        $value = str_replace("\0", '', $value);
        
        // Trim whitespace
        $value = trim($value);
        
        // Convert special characters to HTML entities
        $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        
        // Remove excessive whitespace
        $value = preg_replace('/\s+/', ' ', $value);
        
        return $value;
    }

    public function detectSqlInjection(string $value): bool
    {
        foreach ($this->sqlInjectionPatterns as $pattern) {
            if (preg_match($pattern, $value)) {
                return true;
            }
        }
        return false;
    }

    public function detectXss(string $value): bool
    {
        foreach ($this->xssPatterns as $pattern) {
            if (preg_match($pattern, $value)) {
                return true;
            }
        }
        return false;
    }

    public function detectCommandInjection(string $value): bool
    {
        foreach ($this->commandInjectionPatterns as $pattern) {
            if (preg_match($pattern, $value)) {
                return true;
            }
        }
        return false;
    }

    public function validateInput(array $inputs, array $rules): \Illuminate\Validation\Validator
    {
        return Validator::make($inputs, $rules, $this->messages, $this->customAttributes);
    }

    public function checkInputSecurity(array $inputs): array
    {
        $threats = [];
        
        foreach ($inputs as $key => $value) {
            if (is_string($value) && !empty($value)) {
                if ($this->detectSqlInjection($value)) {
                    $threats[] = "SQL injection attempt detected in field: $key";
                }
                if ($this->detectXss($value)) {
                    $threats[] = "XSS attempt detected in field: $key";
                }
                if ($this->detectCommandInjection($value)) {
                    $threats[] = "Command injection attempt detected in field: $key";
                }
            }
        }
        
        return $threats;
    }

    public function getFileUploadRules(): array
    {
        return [
            'max_size' => config('app.max_upload_size', 10240), // 10MB default
            'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'csv', 'txt', 'zip'],
            'allowed_mime_types' => [
                'image/jpeg',
                'image/png', 
                'image/gif',
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/vnd.ms-excel',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'text/csv',
                'text/plain',
                'application/zip',
            ],
        ];
    }

    public function validateFileUpload($file): array
    {
        $rules = $this->getFileUploadRules();
        $errors = [];
        
        // Check file size
        if ($file->getSize() > $rules['max_size'] * 1024) {
            $errors[] = "File size exceeds maximum of {$rules['max_size']}KB";
        }
        
        // Check extension
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, $rules['allowed_extensions'])) {
            $errors[] = "File type not allowed. Allowed types: " . implode(', ', $rules['allowed_extensions']);
        }
        
        // Check mime type
        $mimeType = $file->getMimeType();
        if (!in_array($mimeType, $rules['allowed_mime_types'])) {
            $errors[] = "Invalid file mime type";
        }
        
        return $errors;
    }

    public function validateCompanyData(string $companyId, string $model, string $recordId): bool
    {
        // Ensure user can only access their company's data
        $user = auth()->user();
        if (!$user) {
            return false;
        }
        
        $userCompanyIds = $user->companies()->pluck('companies.id');
        
        return in_array($companyId, $userCompanyIds->toArray());
    }
}