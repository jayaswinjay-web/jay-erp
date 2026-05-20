<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiKey;
use App\Services\RateLimitService;
use App\Services\SecurityAuditService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ApiController extends Controller
{
    protected RateLimitService $rateLimit;
    protected SecurityAuditService $audit;
    
    public function __construct()
    {
        $this->rateLimit = app(RateLimitService::class);
        $this->audit = app(SecurityAuditService::class);
    }
    
    public function authenticate(Request $request): JsonResponse
    {
        $request->validate([
            'api_key' => 'required|string',
        ]);
        
        $apiKey = ApiKey::where('key', $request->api_key)->first();
        
        if (!$apiKey || !$apiKey->isActive()) {
            $this->audit->logLoginFailed('api: ' . ($request->api_key ?? ''));
            return response()->json([
                'error' => 'Invalid API key',
            ], 401);
        }
        
        $apiKey->recordUsage();
        
        return response()->json([
            'access_token' => $request->api_key,
            'token_type' => 'Bearer',
            'expires_in' => $apiKey->expires_at 
                ? $apiKey->expires_at->diffInSeconds(now()) 
                : null,
            'permissions' => $apiKey->getPermissions(),
        ]);
    }
    
    public function listKeys(Request $request): JsonResponse
    {
        $companyId = session('active_company_id');
        
        $keys = ApiKey::where('company_id', $companyId)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return response()->json($keys);
    }
    
    public function createKey(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'permissions' => 'required|array',
            'expires_at' => 'nullable|date',
        ]);
        
        $companyId = session('active_company_id');
        
        $key = 'jap_' . bin2hex(random_bytes(32));
        
        $apiKey = ApiKey::create([
            'company_id' => $companyId,
            'user_id' => auth()->id(),
            'key' => $key,
            'name' => $request->name,
            'permissions' => $request->permissions,
            'expires_at' => $request->expires_at,
            'status' => 'active',
        ]);
        
        $this->audit->log(auth()->user(), 'api_key_created', $companyId, [
            'name' => $request->name,
            'key_id' => $apiKey->id,
        ]);
        
        return response()->json([
            'id' => $apiKey->id,
            'key' => $key,
            // Key is only shown once!
            'warning' => 'Store this key securely. It will not be shown again.',
        ], 201);
    }
    
    public function revokeKey(ApiKey $apiKey): JsonResponse
    {
        $apiKey->revoke();
        
        $this->audit->log(auth()->user(), 'api_key_revoked', session('active_company_id'), [
            'name' => $apiKey->name,
        ]);
        
        return response()->json(['message' => 'API key revoked']);
    }
    
    public function regenerateKey(ApiKey $apiKey): JsonResponse
    {
        $newKey = $apiKey->regenerate();
        
        $this->audit->log(auth()->user(), 'api_key_regenerated', session('active_company_id'), [
            'name' => $apiKey->name,
        ]);
        
        return response()->json([
            'key' => $newKey,
            'warning' => 'Store this key securely. It will not be shown again.',
        ]);
    }
}