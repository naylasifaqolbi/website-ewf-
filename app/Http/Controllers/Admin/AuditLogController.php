<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'action' => [
                'nullable',
                'in:login,logout,login_failed,activate_account,deactivate_account,update_role'
            ],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:date_from'
            ],
        ]);

        $query = AuditLog::with('user');

        // Pencarian nama, email, aktivitas, dan deskripsi.
        $query->when($validated['search'] ?? null, function ($q, $search) {
            $q->where(function ($subQuery) use ($search) {
                $subQuery->where('action', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        });

        // Filter jenis aktivitas.
        $query->when($validated['action'] ?? null, function ($q, $action) {
            $q->where('action', $action);
        });

        // Filter tanggal mulai.
        $query->when($validated['date_from'] ?? null, function ($q, $date) {
            $q->whereDate('created_at', '>=', $date);
        });

        // Filter tanggal akhir.
        $query->when($validated['date_to'] ?? null, function ($q, $date) {
            $q->whereDate('created_at', '<=', $date);
        });

        $logs = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $totalLogs = AuditLog::count();

        return view('admin.audit-logs.index', compact(
            'logs',
            'totalLogs'
        ));
    }
}
