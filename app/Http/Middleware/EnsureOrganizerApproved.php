<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureOrganizerApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->hasRole('organizer') && ! $user->isApprovedOrganizer()) {
            $isRejected = $user->isRejectedOrganizer();
            $reason = $user->eo_rejection_reason;

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $cpWhatsapp = config('eventra.admin_cp.whatsapp');
            $cpEmail = config('eventra.admin_cp.email');

            $message = $isRejected
                ? 'Akun Event Organizer Anda belum disetujui atau ditolak'.($reason ? " ({$reason})" : '').". Hubungi Admin ({$cpWhatsapp} / {$cpEmail})."
                : "Akun Event Organizer Anda masih menunggu persetujuan Admin. Hubungi CP Admin ({$cpWhatsapp} / {$cpEmail}) untuk validasi akun.";

            return redirect()->route('login')->withErrors([
                'email' => $message,
            ]);
        }

        return $next($request);
    }
}
