<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Rules\ValidPersonName;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);
        $daftarPengguna = User::with('roles')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('organization_name', 'like', "%{$search}%");
                });
            })
            ->when($request->role, function ($query, $role) {
                $query->role($role);
            })
            ->when($request->eo_status, function ($query, $eoStatus) {
                $query->role('organizer')->where('eo_status', $eoStatus);
            })
            ->latest()
            ->paginate(10);

        $daftarRole = Role::all();
        $pendingEoCount = User::role('organizer')->where('eo_status', 'pending')->count();

        return view('admin.users.index', compact('daftarPengguna', 'daftarRole', 'pendingEoCount'));
    }

    public function create(): View
    {
        Gate::authorize('create', User::class);
        $daftarRole = Role::all();

        return view('admin.users.create', compact('daftarRole'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', User::class);
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100', new ValidPersonName],
            'email' => ['required', 'string', 'lowercase', 'email:rfc', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'string', 'exists:roles,name'],
        ]);

        $pengguna = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        $pengguna->assignRole($validated['role']);

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        Gate::authorize('update', $user);
        $daftarRole = Role::all();

        return view('admin.users.edit', compact('user', 'daftarRole'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('update', $user);
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100', new ValidPersonName],
            'email' => ['required', 'string', 'lowercase', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'string', 'exists:roles,name'],
        ]);

        $dataUpdate = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (! empty($validated['password'])) {
            $dataUpdate['password'] = Hash::make($validated['password']);
        }

        $user->update($dataUpdate);
        $user->syncRoles([$validated['role']]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Data pengguna dan hak akses berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if (Auth::id() === $user->id) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Akun yang sedang aktif tidak dapat dihapus.');
        }

        Gate::authorize('delete', $user);

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }

    public function approveOrganizer(User $user): RedirectResponse
    {
        Gate::authorize('update', $user);

        if (! $user->hasRole('organizer')) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Pengguna ini bukan akun Event Organizer.');
        }

        $user->update([
            'eo_status' => 'approved',
            'eo_rejection_reason' => null,
            'is_active' => true,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Akun Event Organizer '{$user->name}' berhasil disetujui (ACC).");
    }

    public function rejectOrganizer(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('update', $user);

        if (! $user->hasRole('organizer')) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Pengguna ini bukan akun Event Organizer.');
        }

        $validated = $request->validate([
            'eo_rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $user->update([
            'eo_status' => 'rejected',
            'eo_rejection_reason' => $validated['eo_rejection_reason'] ?? 'Tidak memenuhi kriteria verifikasi Admin.',
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Pendaftaran Event Organizer '{$user->name}' ditolak.");
    }
}
