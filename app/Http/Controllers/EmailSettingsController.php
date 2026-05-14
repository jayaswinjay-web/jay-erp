<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use Illuminate\Http\Request;

class EmailSettingsController extends Controller
{
    use ScopesCompany;

    public function edit()
    {
        $company = $this->currentCompany();
        
        $settings = $company->emailSettings ?? [];
        return view('settings.email', compact('settings'));
    }

    public function update(Request $request)
    {
        $company = $this->currentCompany();
        
        $company->update(['email_settings' => $request->validated()]);
        return redirect()->route('settings.email.edit')->with('success', 'Email settings updated');
    }

    public function testEmail(Request $request)
    {
        $company = $this->currentCompany();
        
        \Illuminate\Support\Facades\Mail::to($request->email)->send(new \App\Mail\TestMail($company));
        return redirect()->back()->with('success', 'Test email sent');
    }
}
