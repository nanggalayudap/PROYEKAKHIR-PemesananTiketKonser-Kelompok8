<?php

namespace App\Http\Middleware;

use App\Models\ScannerAccessCode;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureScannerIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->hasRole('scanner')) {
            abort(403, 'Akses khusus petugas Scanner.');
        }

        if (! $user->is_active || ! $user->organizer_id) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('scanner.login')
                ->withErrors(['identifier' => 'Akun Scanner Anda telah dinonaktifkan oleh Event Organizer.']);
        }

        $codeId = $request->session()->get('scanner_access_code_id');
        if ($codeId) {
            $accessCode = ScannerAccessCode::find($codeId);
            if (! $accessCode || $accessCode->organizer_id !== $user->organizer_id || ! $accessCode->isUsable()) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('scanner.login')
                    ->withErrors(['access_code' => 'Kode akses Scanner sudah tidak aktif atau kedaluwarsa.']);
            }
        }

        return $next($request);
    }
}
