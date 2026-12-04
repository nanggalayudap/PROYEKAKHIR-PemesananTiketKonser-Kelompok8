<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Support\PhoneNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $redirectTo = $request->query('redirect_to');
        if (is_string($redirectTo) && (Str::startsWith($redirectTo, '/') || Str::startsWith($redirectTo, url('/')))) {
            $request->session()->put('profile_redirect_to', $redirectTo);
        }

        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['whatsapp'] = PhoneNumber::normalize($validated['whatsapp']);

        $hasIdentityColumns = Schema::hasColumn('users', 'identity_type') && Schema::hasColumn('users', 'identity_number');

        if (! $hasIdentityColumns) {
            unset($validated['identity_type'], $validated['identity_number']);
        }

        $user = $request->user();
        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        if (! $hasIdentityColumns) {
            return Redirect::route('profile.edit')->with(
                'error',
                'Data nama/email/WhatsApp tersimpan, tetapi kolom tipe & nomor identitas belum tersedia di database. Jalankan migrasi SQL di Supabase terlebih dahulu.'
            );
        }

        $redirectTo = $request->session()->pull('profile_redirect_to');
        $isProfileReady = $user->hasRole('organizer')
            ? $user->isOrganizerProfileComplete()
            : $user->isProfileComplete();

        if (
            is_string($redirectTo)
            && $isProfileReady
            && (Str::startsWith($redirectTo, '/') || Str::startsWith($redirectTo, url('/')))
        ) {
            return Redirect::to($redirectTo)
                ->with('success', 'Profil berhasil dilengkapi. Silakan lanjutkan aktivitas Anda.');
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
