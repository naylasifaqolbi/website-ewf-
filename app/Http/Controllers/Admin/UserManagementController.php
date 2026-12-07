<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', 'in:admin,hr,user'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $users = User::query()
            ->when($validated['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($validated['role'] ?? null, function ($query, $role) {
                $query->where('role', $role);
            })
            ->when($validated['status'] ?? null, function ($query, $status) {
                $query->where(
                    'is_active',
                    $status === 'active'
                );
            })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        // Distribusi seluruh akun berdasarkan role.
        $roleCounts = User::query()
            ->selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        $totalAccounts = User::count();

        return view('admin.users.index', compact(
            'users',
            'roleCounts',
            'totalAccounts'
        ));
    }

    public function updateStatus(Request $request, User $user)
    {
        abort_unless($request->user()?->role === 'admin', 403);
        
        // Admin tidak boleh menonaktifkan akunnya sendiri.
        if ($user->id === auth()->id()) {
            return back()->with(
                'error',
                'Kamu tidak dapat menonaktifkan akun sendiri.'
            );
        }

        // Ubah status akun.
        $newStatus = !$user->is_active;

        $user->forceFill([
            'is_active' => $newStatus,
        ])->save();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $newStatus ? 'activate_account' : 'deactivate_account',
            'description' => ($newStatus ? 'Mengaktifkan' : 'Menonaktifkan')
                . ' akun ' . $user->name,
            'target_type' => User::class,
            'target_id' => $user->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with(
            'success',
            $newStatus
                ? 'Akun berhasil diaktifkan.'
                : 'Akun berhasil dinonaktifkan.'
        );
    }
        public function updateRole(Request $request, User $user)
        {
            abort_unless($request->user()?->role === 'admin', 403);
        // Admin tidak boleh mengubah role akunnya sendiri.
        if ($user->id === auth()->id()) {
            return back()->with(
                'error',
                'Kamu tidak dapat mengubah role akun sendiri.'
            );
        }

        // Validasi role yang diperbolehkan.
        $validated = $request->validate([
            'role' => ['required', 'in:admin,hr,user'],
        ]);

       // Simpan perubahan role.
        $oldRole = $user->role;

        if ($oldRole === $validated['role']) {
            return back()->with(
                'info',
                'Role pengguna tidak mengalami perubahan.'
            );
        }

        $user->update([
            'role' => $validated['role'],
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'update_role',
            'description' => "Mengubah role {$user->name} dari {$oldRole} menjadi {$validated['role']}",
            'target_type' => User::class,
            'target_id' => $user->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with(
            'success',
            'Role pengguna berhasil diperbarui.'
        );
    }
}
