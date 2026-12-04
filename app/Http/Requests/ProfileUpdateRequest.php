<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Rules\IndonesianPhoneNumber;
use App\Rules\ValidPersonName;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isCustomer = $this->user()?->hasRole('customer') ?? true;
        $isOrganizer = $this->user()?->hasRole('organizer') ?? false;
        $identityRule = $isCustomer ? 'required' : 'nullable';
        $organizerRule = $isOrganizer ? 'required' : 'nullable';

        return [
            'name' => ['required', 'string', 'min:2', 'max:100', new ValidPersonName],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email:rfc',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'whatsapp' => ['required', 'string', 'max:25', new IndonesianPhoneNumber],
            'identity_type' => [$identityRule, 'string', Rule::in(['KTP', 'SIM', 'Paspor', 'Kartu Pelajar'])],
            'identity_number' => [$identityRule, 'string', 'min:5', 'max:50', 'regex:/^[A-Za-z0-9\-\s]+$/'],
            'organization_name' => [$organizerRule, 'string', 'max:255'],
            'office_address' => [$organizerRule, 'string', 'max:500'],
            'eo_description' => [$organizerRule, 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'whatsapp.required' => 'Nomor WhatsApp / telepon wajib diisi.',
            'identity_type.required' => 'Tipe identitas wajib dipilih.',
            'identity_type.in' => 'Tipe identitas harus KTP, SIM, Paspor, atau Kartu Pelajar.',
            'identity_number.required' => 'Nomor identitas wajib diisi.',
            'identity_number.min' => 'Nomor identitas minimal 5 karakter.',
            'identity_number.regex' => 'Nomor identitas hanya boleh berisi huruf, angka, spasi, atau tanda hubung.',
        ];
    }
}
