<?php

namespace App\Livewire\Settings;

use Livewire\Component;
use App\Models\CompanySetting;

class EmailSettings extends Component
{
    public $mailDriver = 'smtp';
    public $mailHost = '';
    public $mailPort = 587;
    public $mailUsername = '';
    public $mailPassword = '';
    public $mailEncryption = 'tls';
    public $mailFromAddress = '';
    public $mailFromName = '';

    public function mount()
    {
        $companyId = session('active_company_id');
        $settings = CompanySetting::where('company_id', $companyId)->first();
        if ($settings && $settings->settings) {
            $mail = $settings->settings['mail'] ?? [];
            $this->mailDriver = $mail['driver'] ?? config('mail.default', 'smtp');
            $this->mailHost = $mail['host'] ?? config('mail.mailers.smtp.host', '');
            $this->mailPort = $mail['port'] ?? config('mail.mailers.smtp.port', 587);
            $this->mailUsername = $mail['username'] ?? config('mail.mailers.smtp.username', '');
            $this->mailEncryption = $mail['encryption'] ?? config('mail.mailers.smtp.encryption', 'tls');
            $this->mailFromAddress = $mail['from_address'] ?? config('mail.from.address', '');
            $this->mailFromName = $mail['from_name'] ?? config('mail.from.name', '');
        }
    }

    public function save()
    {
        $this->validate([
            'mailDriver' => 'required|in:smtp,sendmail,mailgun,ses,postmark,log',
            'mailHost' => 'nullable|string|max:255',
            'mailPort' => 'required|integer|min:1|max:65535',
            'mailUsername' => 'nullable|string|max:255',
            'mailEncryption' => 'nullable|in:tls,ssl,null',
            'mailFromAddress' => 'required|email|max:255',
            'mailFromName' => 'nullable|string|max:255',
        ]);

        $companyId = session('active_company_id');
        $settings = CompanySetting::firstOrCreate(
            ['company_id' => $companyId],
            ['id' => (string) \Illuminate\Support\Str::ulid()]
        );

        $currentSettings = $settings->settings ?? [];
        $currentSettings['mail'] = [
            'driver' => $this->mailDriver,
            'host' => $this->mailHost,
            'port' => $this->mailPort,
            'username' => $this->mailUsername,
            'password' => $this->mailPassword ?: ($currentSettings['mail']['password'] ?? ''),
            'encryption' => $this->mailEncryption,
            'from_address' => $this->mailFromAddress,
            'from_name' => $this->mailFromName,
        ];

        $settings->settings = $currentSettings;
        $settings->save();

        session()->flash('success', 'Email settings updated successfully');
    }

    public function render()
    {
        return view('livewire.settings.email-settings');
    }
}
