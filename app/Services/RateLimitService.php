<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class RateLimitService
{
    protected const DEFAULT_LIMIT = 60; // requests per minute
    protected const AUTH_LIMIT = 5; // login attempts per minute
    protected const EXPORT_LIMIT = 10; // exports per minute
    protected const API_LIMIT = 100; // API requests per minute
    
    public function check(string $key, int $limit = null, int $decaySeconds = 60): bool
    {
        $limit = $limit ?? self::DEFAULT_LIMIT;
        $cacheKey = "rate_limit:{$key}";
        
        $current = Cache::get($cacheKey, 0);
        
        if ($current >= $limit) {
            return false;
        }
        
        Cache::put($cacheKey, $current + 1, now()->addSeconds($decaySeconds));
        
        return true;
    }
    
    public function checkAndIncrement(string $key, int $limit = null, int $decaySeconds = 60): bool
    {
        return $this->check($key, $limit, $decaySeconds);
    }
    
    public function getRemaining(string $key, int $limit = null): int
    {
        $limit = $limit ?? self::DEFAULT_LIMIT;
        $cacheKey = "rate_limit:{$key}";
        
        $current = Cache::get($cacheKey, 0);
        
        return max(0, $limit - $current);
    }
    
    public function reset(string $key): void
    {
        Cache::forget("rate_limit:{$key}");
    }
    
    public function attemptAuth(string $email): bool
    {
        $key = "auth:" . md5($email);
        
        return $this->check($key, self::AUTH_LIMIT, 300); // 5 minutes lockout after 5 failed attempts
    }
    
    public function recordFailedAuth(string $email): void
    {
        $key = "auth:" . md5($email);
        $cacheKey = "rate_limit:{$key}";
        
        $current = Cache::get($cacheKey, 0);
        Cache::put($cacheKey, $current + 1, now()->addMinutes(15));
    }
    
    public function getAuthAttempts(string $email): int
    {
        $key = "auth:" . md5($email);
        $cacheKey = "rate_limit:{$key}";
        
        return Cache::get($cacheKey, 0);
    }
    
    public function isLockedOut(string $email): bool
    {
        return $this->getAuthAttempts($email) >= self::AUTH_LIMIT;
    }
    
    public function checkExport(string $userId): bool
    {
        $key = "export:" . $userId;
        
        return $this->check($key, self::EXPORT_LIMIT, 60);
    }
    
    public function checkApi(string $apiKey): bool
    {
        $key = "api:" . md5($apiKey);
        
        return $this->check($key, self::API_LIMIT, 60);
    }
    
    public function getUserRateLimitStatus(string $userId): array
    {
        return [
            'auth_attempts' => $this->getAuthAttempts($userId),
            'auth_limit' => self::AUTH_LIMIT,
            'api_limit' => self::API_LIMIT,
            'export_limit' => self::EXPORT_LIMIT,
        ];
    }
}