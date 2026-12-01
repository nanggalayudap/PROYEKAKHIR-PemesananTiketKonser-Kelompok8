<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('email')) {
            $request->merge(['email' => strtolower(trim($request->input('email')))]);
        }

        if ($request->filled('username')) {
            $request->merge(['username' => strtolower(trim($request->input('username')))]);
        }

        $validated = $request->validate([
            'account_type' => ['nullable', 'in:customer,eo'],
            'name' => ['required', 'string', 'max:255'],
            'username' => ['nullable', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'whatsapp' => ['nullable', 'string', 'max:25'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'organization_name' => ['required_if:account_type,eo', 'nullable', 'string', 'max:255'],
            'office_address' => ['required_if:account_type,eo', 'nullable', 'string'],
            'eo_description' => ['required_if:account_type,eo', 'nullable', 'string'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $isEo = ($validated['account_type'] ?? 'customer') === 'eo';

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'] ?? null,
            'whatsapp' => $validated['whatsapp'] ?? null,
            'email' => $validated['email'],
            'organization_name' => $isEo ? ($validated['organization_name'] ?? null) : null,
            'office_address' => $isEo ? ($validated['office_address'] ?? null) : null,
            'eo_description' => $isEo ? ($validated['eo_description'] ?? null) : null,
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        $user->assignRole($isEo ? 'organizer' : 'customer');

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
