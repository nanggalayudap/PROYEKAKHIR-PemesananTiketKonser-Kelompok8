<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCustomerProfileComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->isProfileComplete()) {
            $concert = $request->route('concert');
            $redirectBack = $concert
                ? route('concerts.show', $concert)
                : url()->previous();

            $request->session()->put('profile_redirect_to', $redirectBack);

            return redirect()
                ->route('profile.edit')
                ->with('profile_incomplete', 'Lengkapi data profil Anda (nama lengkap, nomor WhatsApp aktif 10–15 digit, tipe & nomor identitas) terlebih dahulu sebelum memesan tiket.');
        }

        return $next($request);
    }
}
