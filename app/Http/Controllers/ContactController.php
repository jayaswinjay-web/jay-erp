<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Notification;
use App\Models\Lead;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'company' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        $contactMessage = ContactMessage::create($validated);

        // Create a Lead from the contact form
        $company = Company::first();
        if (!$company) {
            \Illuminate\Support\Facades\Log::info('No company found, creating...');
            $company = Company::create([
                'id' => Str::ulid(),
                'name' => 'Website Leads',
                'status' => 'active',
            ]);
            \Illuminate\Support\Facades\Log::info('Company created: ' . $company->id);
        }
        \Illuminate\Support\Facades\Log::info('Company ID: ' . $company->id);
        
        $superAdmin = User::role('Super Admin')->first();
        if (!$superAdmin) {
            \Illuminate\Support\Facades\Log::info('No super admin found, creating...');
            $superAdmin = User::firstOrCreate(
                ['email' => 'superadmin@jayerp.com'],
                [
                    'id' => Str::ulid(),
                    'name' => 'Super Admin',
                    'password' => bcrypt('password'),
                    'phone' => '+1-555-0100',
                ]
            );
            if (!$superAdmin->hasRole('Super Admin')) {
                $superAdmin->assignRole('Super Admin');
            }
            \Illuminate\Support\Facades\Log::info('Super admin created: ' . $superAdmin->id);
        }
        \Illuminate\Support\Facades\Log::info('Super Admin ID: ' . $superAdmin->id);
        
        \Illuminate\Support\Facades\Log::info('Creating lead with company_id: ' . $company->id . ', created_by: ' . $superAdmin->id . ', assigned_to: ' . $superAdmin->id);
        
        try {
            $lead = Lead::create([
                'id' => Str::ulid(),
                'company_id' => $company->id,
                'name' => $validated['first_name'] . ' ' . $validated['last_name'],
                'company_name' => $validated['company'] ?? $validated['email'],
                'email' => $validated['email'],
                'phone' => $request->input('phone', ''),
                'source' => 'web',
                'status' => 'new',
                'estimated_value' => 0,
                'created_by' => $superAdmin->id,
                'assigned_to' => $superAdmin->id,
            ]);
            \Illuminate\Support\Facades\Log::info('Lead created: ' . $lead->id);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Lead creation failed: ' . $e->getMessage());
            throw $e;
        }
        
        // Notify all Super Admins
        $superAdmins = User::role('Super Admin')->get();
        $companyName = $validated['company'] ?? $validated['email'];
        $phone = $request->input('phone', 'No phone');
        
        foreach ($superAdmins as $superAdmin) {
            Notification::create([
                'id' => Str::ulid(),
                'user_id' => $superAdmin->id,
                'type' => 'new_lead',
                'title' => 'New Lead from Website',
                'message' => "New lead: {$validated['first_name']} {$validated['last_name']} from {$companyName}. Phone: {$phone}",
                'data' => json_encode([
                    'lead_id' => $lead->id,
                    'contact_message_id' => $contactMessage->id,
                    'first_name' => $validated['first_name'],
                    'last_name' => $validated['last_name'],
                    'email' => $validated['email'],
                    'company' => $validated['company'],
                    'phone' => $phone,
                ]),
                'is_read' => false,
            ]);
        }
        
        return redirect()->back()->with('success', 'Thank you for your message! We will get back to you soon.');
    }
}
