<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Storage;

class IdentityDocumentController extends Controller
{
    /**
     * Menampilkan dokumen identitas pesanan.
     * Hanya boleh dilihat: pemilik pesanan, EO pemilik konser tersebut, dan admin.
     */
    public function show(Order $order)
    {
        $user = auth()->user();
        $order->loadMissing('concert');

        $allowed = $order->user_id === $user->id
            || $user->hasRole('admin')
            || ($user->hasRole('organizer') && $order->concert->user_id === $user->id);

        abort_unless($allowed, 403);

        abort_unless(
            $order->identity_document && Storage::disk('local')->exists($order->identity_document),
            404,
            'Dokumen identitas tidak tersedia.'
        );

        return Storage::disk('local')->response(
            $order->identity_document,
            null,
            ['Cache-Control' => 'private, no-store']
        );
    }
}
