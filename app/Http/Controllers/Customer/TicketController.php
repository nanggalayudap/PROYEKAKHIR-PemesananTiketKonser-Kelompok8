<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class TicketController extends Controller
{
    /** Tiket Saya digabung dengan Dashboard Customer. */
    public function index(): RedirectResponse
    {
        return redirect()->route('customer.dashboard');
    }
}
