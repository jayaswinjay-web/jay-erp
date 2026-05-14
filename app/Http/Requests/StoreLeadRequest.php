<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'source' => 'required|in:web,referral,cold_call,social,existing_customer,other',
            'priority' => 'nullable|in:low,medium,high,urgent',
            'status' => 'nullable|in:new,contacted,qualified,proposal,negotiation,won,lost',
        ];
    }
}
