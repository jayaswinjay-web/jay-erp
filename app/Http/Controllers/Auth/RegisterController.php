<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Spatie\Permission\Models\Role;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'promo_code' => ['required', 'string'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'company_name' => ['required', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:100'],
            'company_size' => ['nullable', 'string', 'max:20'],
        ]);

        // Validate promo code
        $promo = \App\Models\PromoCode::where('code', strtoupper($request->promo_code))
            ->where('status', 'active')
            ->first();

        if (!$promo) {
            return back()->withErrors(['promo_code' => 'Invalid promo code'])->withInput();
        }
        
        if ($promo->expires_at && $promo->expires_at->isPast()) {
            return back()->withErrors(['promo_code' => 'Promo code has expired'])->withInput();
        }
        
        if ($promo->uses_count >= $promo->max_uses) {
            return back()->withErrors(['promo_code' => 'Promo code has reached maximum uses'])->withInput();
        }

        DB::transaction(function () use ($request, $promo) {
            $company = Company::create([
                'name' => $request->company_name,
                'industry' => $request->industry,
                'company_size' => $request->company_size,
                'address_line1' => '',
                'city' => '',
                'state' => '',
                'postal_code' => '',
                'country' => 'US',
                'phone' => $request->phone ?? '',
                'email' => $request->email,
                'status' => 'active',
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'company_id' => $company->id,
            ]);

            $company->users()->attach($user->id);

            $adminRole = Role::firstOrCreate(['name' => 'Enterprise Admin', 'guard_name' => 'web']);
            $user->assignRole($adminRole);

            // Mark promo as used
            $promo->update([
                'uses_count' => $promo->uses_count + 1,
                'used_at' => now(),
            ]);

            Auth::login($user);
        });

        return redirect('/dashboard');
    }
}