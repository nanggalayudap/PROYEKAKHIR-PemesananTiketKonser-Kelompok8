<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\ScannerAccessCode;
use App\Models\Ticket;
use App\Models\TicketScan;
use App\Models\User;
use App\Rules\IndonesianPhoneNumber;
use App\Rules\ValidPersonName;
use App\Support\PhoneNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class ScannerController extends Controller
{
    public function index(): View
    {
        $organizerId = Auth::id();

        $scanners = User::query()
            ->where('organizer_id', $organizerId)
            ->role('scanner')
            ->withCount('ticketScans')
            ->latest()
            ->get();

        $accessCodes = ScannerAccessCode::with('scanner')
            ->where('organizer_id', $organizerId)
            ->latest()
            ->get();

        $scanHistory = TicketScan::with(['scanner', 'concert', 'ticket.ticketType'])
            ->where('organizer_id', $organizerId)
            ->latest('scanned_at')
            ->paginate(15);

        $totalPaidTickets = Ticket::whereHas('order', function ($query) use ($organizerId) {
            $query->where('status', 'paid')
                ->whereHas('concert', fn ($q) => $q->where('user_id', $organizerId));
        })->count();

        $usedTickets = Ticket::where('is_checked_in', true)
            ->whereHas('order.concert', fn ($q) => $q->where('user_id', $organizerId))
            ->count();

        $stats = [
            'active_scanners' => $scanners->where('is_active', true)->count(),
            'total_scanners' => $scanners->count(),
            'active_codes' => $accessCodes->filter(fn (ScannerAccessCode $code) => $code->isUsable())->count(),
            'used_tickets' => $usedTickets,
            'total_paid_tickets' => $totalPaidTickets,
        ];

        return view('organizer.scanners.index', compact('scanners', 'accessCodes', 'scanHistory', 'stats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', new ValidPersonName],
            'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:50', 'unique:users,username'],
            'email' => ['required', 'string', 'lowercase', 'email:rfc', 'max:255', 'unique:users,email'],
            'whatsapp' => ['nullable', 'string', 'max:25', new IndonesianPhoneNumber],
            'generate_code' => ['nullable', 'boolean'],
            'code_expires_at' => ['nullable', 'date', 'after:now'],
        ]);

        $organizerId = Auth::id();
        $generatedCode = null;

        DB::transaction(function () use ($validated, $organizerId, &$generatedCode): void {
            $scanner = User::create([
                'organizer_id' => $organizerId,
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'whatsapp' => ! empty($validated['whatsapp']) ? PhoneNumber::normalize($validated['whatsapp']) : null,
                'password' => Hash::make(Str::random(24)),
                'is_active' => true,
            ]);

            $scannerRole = Role::firstOrCreate(['name' => 'scanner']);
            $scanner->assignRole($scannerRole);

            if (! empty($validated['generate_code'])) {
                $generatedCode = $this->generateUniqueAccessCode();
                ScannerAccessCode::create([
                    'organizer_id' => $organizerId,
                    'scanner_id' => $scanner->id,
                    'code' => $generatedCode,
                    'label' => 'Kode '.$scanner->name,
                    'is_active' => true,
                    'expires_at' => $validated['code_expires_at'] ?? null,
                ]);
            }
        });

        $message = "Akun Scanner '{$validated['name']}' berhasil ditambahkan.";
        if ($generatedCode) {
            $message .= " Kode akses: {$generatedCode}";
        }

        return redirect()->route('organizer.scanners.index')->with('success', $message);
    }

    public function update(Request $request, User $scanner): RedirectResponse
    {
        Gate::authorize('manageScanner', $scanner);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', new ValidPersonName],
            'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:50', Rule::unique('users', 'username')->ignore($scanner->id)],
            'email' => ['required', 'string', 'lowercase', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($scanner->id)],
            'whatsapp' => ['nullable', 'string', 'max:25', new IndonesianPhoneNumber],
        ]);

        if (! empty($validated['whatsapp'])) {
            $validated['whatsapp'] = PhoneNumber::normalize($validated['whatsapp']);
        }

        $scanner->update($validated);

        return redirect()->route('organizer.scanners.index')
            ->with('success', "Data Scanner '{$scanner->name}' berhasil diperbarui.");
    }

    public function toggleStatus(User $scanner): RedirectResponse
    {
        Gate::authorize('manageScanner', $scanner);

        $scanner->update(['is_active' => ! $scanner->is_active]);
        $statusLabel = $scanner->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('organizer.scanners.index')
            ->with('success', "Akun Scanner '{$scanner->name}' berhasil {$statusLabel}.");
    }

    public function destroy(User $scanner): RedirectResponse
    {
        Gate::authorize('manageScanner', $scanner);

        $name = $scanner->name;
        $scanner->delete();

        return redirect()->route('organizer.scanners.index')
            ->with('success', "Akun Scanner '{$name}' berhasil dihapus.");
    }

    public function storeCode(Request $request): RedirectResponse
    {
        $organizerId = Auth::id();

        $validated = $request->validate([
            'scanner_id' => ['nullable', 'integer', 'exists:users,id'],
            'label' => ['nullable', 'string', 'max:100'],
            'code' => ['nullable', 'string', 'alpha_dash', 'min:4', 'max:64', 'unique:scanner_access_codes,code'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ]);

        if (! empty($validated['scanner_id'])) {
            $scanner = User::findOrFail($validated['scanner_id']);
            Gate::authorize('manageScanner', $scanner);
        }

        $codeValue = ! empty($validated['code'])
            ? strtoupper($validated['code'])
            : $this->generateUniqueAccessCode();

        ScannerAccessCode::create([
            'organizer_id' => $organizerId,
            'scanner_id' => $validated['scanner_id'] ?? null,
            'code' => $codeValue,
            'label' => $validated['label'] ?? null,
            'is_active' => true,
            'expires_at' => $validated['expires_at'] ?? null,
        ]);

        return redirect()->route('organizer.scanners.index')
            ->with('success', "Kode akses '{$codeValue}' berhasil dibuat.");
    }

    public function toggleCode(ScannerAccessCode $accessCode): RedirectResponse
    {
        Gate::authorize('manage', $accessCode);

        $accessCode->update(['is_active' => ! $accessCode->is_active]);
        $statusLabel = $accessCode->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('organizer.scanners.index')
            ->with('success', "Kode akses '{$accessCode->code}' berhasil {$statusLabel}.");
    }

    public function destroyCode(ScannerAccessCode $accessCode): RedirectResponse
    {
        Gate::authorize('manage', $accessCode);

        $code = $accessCode->code;
        $accessCode->delete();

        return redirect()->route('organizer.scanners.index')
            ->with('success', "Kode akses '{$code}' berhasil dihapus.");
    }

    private function generateUniqueAccessCode(): string
    {
        do {
            $code = 'SCN-'.strtoupper(Str::random(6));
        } while (ScannerAccessCode::where('code', $code)->exists());

        return $code;
    }
}
