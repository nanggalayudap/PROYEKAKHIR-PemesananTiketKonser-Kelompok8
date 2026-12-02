<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PrivacyController extends Controller
{
    public function show(Request $request)
    {
        return view($request->boolean('embed') ? 'customer.privacy-embed' : 'customer.privacy');
    }

    public function accept(Request $request)
    {
        $accepted = $request->boolean('accept_privacy');

        if ($accepted) {
            session([
                'privacy_token'       => Str::random(40),
                'privacy_accepted_at' => now()->toIso8601String(),
            ]);
        } else {
            session()->forget(['privacy_token', 'privacy_accepted_at']);
        }

        return view('customer.privacy-done', compact('accepted'));
    }
}
