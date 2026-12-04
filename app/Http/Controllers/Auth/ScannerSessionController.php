<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ScannerAccessCode;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ScannerSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.scanner-login');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'identifier' => ['required', 'string', 'max:255'],
            'access_code' => ['required', 'string', 'max:64'],
        ], [
            'identifier.required' => 'Username atau email Scanner wajib diisi.',
            'access_code.required' => 'Kode akses dari EO wajib diisi.',
        ]);

        $identifier = strtolower(trim($validated['identifier']));
        $codeInput = strtoupper(trim($validated['access_code']));

        $scanner = User::query()
            ->role('scanner')
            ->where(function ($query) use ($identifier) {
                $query->whereRaw('LOWER(username) = ?', [$identifier])
                    ->orWhereRaw('LOWER(email) = ?', [$identifier]);
            })
            ->first();

        if (! $scanner || ! $scanner->organizer_id) {
            throw ValidationException::withMessages([
                'identifier' => 'Akun Scanner tidak ditemukan.',
            ]);
        }

        if (! $scanner->is_active) {
            throw ValidationException::withMessages([
                'identifier' => 'Akun Scanner Anda sedang dinonaktifkan oleh Event Organizer.',
            ]);
        }

        $accessCode = ScannerAccessCode::query()
            ->where('code', $codeInput)
            ->where('organizer_id', $scanner->organizer_id)
            ->where(function ($query) use ($scanner) {
                $query->whereNull('scanner_id')
                    ->orWhere('scanner_id', $scanner->id);
            })
            ->first();

        if (! $accessCode || ! $accessCode->isUsable()) {
            throw ValidationException::withMessages([
                'access_code' => 'Kode akses tidak valid, sudah kedaluwarsa, atau telah dinonaktifkan.',
            ]);
        }

        $accessCode->update(['last_used_at' => now()]);

        Auth::login($scanner);
        $request->session()->regenerate();
        $request->session()->put('scanner_access_code_id', $accessCode->id);

        return redirect()->route('scanner.dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $recallerCookie = Auth::guard('web')->getRecallerName();

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('scanner.login')
            ->withCookie(Cookie::forget(config('session.cookie')))
            ->withCookie(Cookie::forget($recallerCookie));
    }
}
