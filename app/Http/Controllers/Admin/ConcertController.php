<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Concert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ConcertController extends Controller
{
    public function index(Request $request): View
    {
        $daftarKonser = Concert::with(['user', 'ticketTypes'])
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10);

        return view('admin.concerts.index', compact('daftarKonser'));
    }

    public function show(Concert $concert): View
    {
        Gate::authorize('view', $concert);
        $concert->load(['user', 'ticketTypes']);

        return view('admin.concerts.show', compact('concert'));
    }

    public function updateStatus(Request $request, Concert $concert): RedirectResponse
    {
        Gate::authorize('moderate', $concert);
        $validated = $request->validate([
            'status' => ['required', 'in:draft,published,rejected,closed'],
            'rejection_reason' => ['nullable', 'string', 'max:1000', 'required_if:status,rejected'],
        ], [
            'rejection_reason.required_if' => 'Alasan penolakan wajib diisi jika konser ditolak.',
        ]);

        $concert->update([
            'status' => $validated['status'],
            'rejection_reason' => $validated['status'] === 'rejected' ? $validated['rejection_reason'] : null,
        ]);

        $pesanStatus = match ($validated['status']) {
            'published' => 'Konser disetujui dan resmi tayang di katalog.',
            'rejected' => 'Konser ditolak beserta catatan alasan penolakan.',
            'closed' => 'Konser telah ditutup.',
            default => 'Status konser dikembalikan ke draft.',
        };

        return redirect()->back()->with('success', $pesanStatus);
    }
}