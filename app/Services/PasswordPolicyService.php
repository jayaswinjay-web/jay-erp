<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PasswordPolicyService
{
    protected $minLength = 8;
    protected $requireUppercase = true;
    protected $requireLowercase = true;
    protected $requireNumbers = true;
    protected $requireSpecialChars = true;
    
    public function validate(string $password): array
    {
        $errors = [];
        
        if (strlen($password) < $this->minLength) {
            $errors[] = "Password must be at least {$this->minLength} characters";
        }
        
        if ($this->requireUppercase && !preg_match('/[A-Z]/', $password)) {
            $errors[] = "Password must contain at least one uppercase letter";
        }
        
        if ($this->requireLowercase && !preg_match('/[a-z]/', $password)) {
            $errors[] = "Password must contain at least one lowercase letter";
        }
        
        if ($this->requireNumbers && !preg_match('/[0-9]/', $password)) {
            $errors[] = "Password must contain at least one number";
        }
        
        if ($this->requireSpecialChars && !preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
            $errors[] = "Password must contain at least one special character";
        }
        
        return $errors;
    }
    
    public function check(string $password, User $user = null): array
    {
        $errors = $this->validate($password);
        
        // Check against common passwords
        if ($this->isCommonPassword($password)) {
            $errors[] = "This password is too common. Please choose a stronger password.";
        }
        
        // Check against user info if provided
        if ($user) {
            if ($this->containsUserInfo($password, $user)) {
                $errors[] = "Password cannot contain your name or email";
            }
            
            if ($this->isSimilarToOldPassword($password, $user)) {
                $errors[] = "Password cannot be similar to your previous password";
            }
        }
        
        return $errors;
    }
    
    protected function isCommonPassword(string $password): bool
    {
        $commonPasswords = [
            'password', 'password123', '12345678', '123456789', 'qwerty',
            'admin', 'letmein', 'welcome', 'monkey', 'dragon',
            'master', 'login', 'passw0rd', 'foo', 'bar',
        ];
        
        return in_array(strtolower($password), $commonPasswords);
    }
    
    protected function containsUserInfo(string $password, User $user): bool
    {
        $password = strtolower($password);
        
        if (str_contains($password, strtolower($user->name))) {
            return true;
        }
        
        if (str_contains($password, strtolower($user->email))) {
            return true;
        }
        
        $company = $user->companies()->first();
        if ($company && str_contains($password, strtolower($company->name))) {
            return true;
        }
        
        return false;
    }
    
    protected function isSimilarToOldPassword(string $password, User $user): bool
    {
        $oldPasswords = $user->password_history ?? [];
        
        foreach ($oldPasswords as $hash) {
            if (Hash::check($password, $hash)) {
                return true;
            }
        }
        
        return false;
    }
    
    public function getPasswordRequirements(): array
    {
        return [
            "Minimum {$this->minLength} characters",
            $this->requireUppercase ? 'At least one uppercase letter' : null,
            $this->requireLowercase ? 'At least one lowercase letter' : null,
            $this->requireNumbers ? 'At least one number' : null,
            $this->requireSpecialChars ? 'At least one special character (!@#$%^&*)' : null,
        ];
    }
    
    public function setPolicy(array $config): void
    {
        $this->minLength = $config['min_length'] ?? $this->minLength;
        $this->requireUppercase = $config['require_uppercase'] ?? $this->requireUppercase;
        $this->requireLowercase = $config['require_lowercase'] ?? $this->requireLowercase;
        $this->requireNumbers = $config['require_numbers'] ?? $this->requireNumbers;
        $this->requireSpecialChars = $config['require_special_chars'] ?? $this->requireSpecialChars;
    }
}