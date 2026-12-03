<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Rules\IndonesianPhoneNumber;
use App\Support\PhoneNumber;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('email')) {
            $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        }

        if ($request->filled('username')) {
            $request->merge(['username' => strtolower(trim((string) $request->input('username')))]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['nullable', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'whatsapp' => ['required', 'string', 'max:25', new IndonesianPhoneNumber],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'username.unique' => 'Username ini sudah digunakan.',
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'username' => $validated['username'] ?? null,
            'whatsapp' => PhoneNumber::normalize($validated['whatsapp']),
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        $customerRole = Role::firstOrCreate(['name' => 'customer']);
        $user->assignRole($customerRole);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }

    public function createOrganizer(): View
    {
        return view('auth.register-organizer');
    }

    public function storeOrganizer(Request $request): RedirectResponse
    {
        if ($request->filled('email')) {
            $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        }

        if ($request->filled('username')) {
            $request->merge(['username' => strtolower(trim((string) $request->input('username')))]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'alpha_dash', 'unique:users,username'],
            'whatsapp' => ['required', 'string', 'max:25', new IndonesianPhoneNumber],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'organization_name' => ['required', 'string', 'max:255'],
            'office_address' => ['required', 'string', 'max:500'],
            'eo_description' => ['required', 'string', 'max:1000'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'name.required' => 'Nama penanggung jawab (PIC) wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username ini sudah digunakan.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'organization_name.required' => 'Nama perusahaan / organisasi EO wajib diisi.',
            'office_address.required' => 'Alamat kantor EO wajib diisi.',
            'eo_description.required' => 'Deskripsi singkat penyelenggara wajib diisi.',
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'username' => $validated['username'],
            'whatsapp' => PhoneNumber::normalize($validated['whatsapp']),
            'email' => $validated['email'],
            'organization_name' => trim($validated['organization_name']),
            'office_address' => trim($validated['office_address']),
            'eo_description' => trim($validated['eo_description']),
            'password' => Hash::make($validated['password']),
            'is_active' => true,
            'eo_status' => 'pending',
        ]);

        $organizerRole = Role::firstOrCreate(['name' => 'organizer']);
        $user->assignRole($organizerRole);

        event(new Registered($user));

        $cpWhatsapp = config('eventra.admin_cp.whatsapp');
        $cpEmail = config('eventra.admin_cp.email');

        return redirect()->route('login')->with(
            'status',
            "Pendaftaran Event Organizer berhasil dikirim dan sedang menunggu persetujuan Admin. Silakan hubungi Contact Person Admin ({$cpWhatsapp} / {$cpEmail}) untuk mempercepat proses validasi akun."
        );
    }
}
