<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\Application;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan Dashboard User.
     */
    public function user(): View|RedirectResponse
    {
        return $this->checkRole('user', 'dashboard.user');
    }

    /**
     * Menampilkan Dashboard Admin.
     */
    public function admin(): View|RedirectResponse
    {
        return $this->checkRole('admin', 'dashboard.admin');
    }

    /**
     * Menampilkan Dashboard HR.
     */
    public function hr(): View|RedirectResponse
    {
        return $this->checkRole('hr', 'dashboard.hr');
    }

    /**
     * Memeriksa autentikasi dan role pengguna.
     */
    private function checkRole(
        string $requiredRole,
        string $view
    ): View|RedirectResponse {

        $user = Auth::user();

        // Memeriksa apakah pengguna sudah login.
        if (!$user) {
            return redirect()
                ->route('login')
                ->with('login_error', 'Silakan login terlebih dahulu.');
        }

        // Memeriksa status akun.
        if (!$user->is_active) {
            Auth::logout();

            return redirect()
                ->route('login')
                ->with('login_error', 'Akun kamu sedang dinonaktifkan.');
        }

        // Memeriksa kesesuaian role.
        if ($user->role !== $requiredRole) {
            return match ($user->role) {
                'user' => redirect()->route('dashboard.user'),
                'admin' => redirect()->route('dashboard.admin'),
                'hr' => redirect()->route('dashboard.hr'),
                default => redirect()
                    ->route('login')
                    ->with('login_error', 'Role akun tidak dikenali.'),
            };
        }

        // Data dasar pengguna.
        $dashboardData = [
            'username' => $user->name,
            'role' => $user->role,
            'isActive' => $user->is_active,
        ];

        // Mengambil data pengajuan khusus Dashboard User.
        if ($requiredRole === 'user') {

            $userApplications = Application::where('user_id', $user->id);

            $dashboardData['totalApplications'] = (clone $userApplications)->count();

            $dashboardData['pendingApplications'] = (clone $userApplications)
                ->where('status', 'pending')
                ->count();

            $dashboardData['processingApplications'] = (clone $userApplications)
                ->where('status', 'in_selection')
                ->count();

            $dashboardData['completedApplications'] = (clone $userApplications)
                ->whereIn('status', ['accepted', 'rejected', 'completed'])
                ->count();

            // Mengambil lima pengajuan terbaru.
            $dashboardData['latestApplications'] = (clone $userApplications)
                ->with(['internshipDetail', 'jobDetail'])
                ->orderByDesc('submitted_at')
                ->orderByDesc('id')
                ->limit(5)
                ->get();

            // Mengambil dokumen magang yang diterbitkan HR
            // khusus untuk pengajuan milik pengguna yang sedang login.
            $dashboardData['myGeneratedDocuments'] =
                \App\Models\ApplicationGeneratedDocument::with('application')
                    ->whereHas('application', function ($query) use ($user) {
                        $query->where('user_id', $user->id);
                    })
                    ->orderByDesc('issued_at')
                    ->get();
        }

        // Data khusus Dashboard HR.
        if ($requiredRole === 'hr') {

            $dashboardData['totalApplications'] = Application::count();

            $dashboardData['totalJobApplicants'] = Application::where(
                'application_type',
                'job'
            )->count();

            $dashboardData['totalInternshipApplicants'] = Application::where(
                'application_type',
                'internship'
            )->count();

            $dashboardData['pendingApplications'] = Application::where(
                'status',
                'pending'
            )->count();

            $dashboardData['inSelectionApplications'] = Application::where(
                'status',
                'in_selection'
            )->count();

            $dashboardData['acceptedApplications'] = Application::where(
                'status',
                'accepted'
            )->count();

            $dashboardData['rejectedApplications'] = Application::where(
                'status',
                'rejected'
            )->count();

            $dashboardData['completedApplications'] = Application::where(
                'status',
                'completed'
            )->count();

            $dashboardData['unverifiedDocuments'] =
                \App\Models\ApplicationDocument::where(
                    'is_verified',
                    false
                )->count();

            $dashboardData['latestApplications'] = Application::with([
                'internshipDetail',
                'jobDetail',
            ])
                ->orderByDesc('submitted_at')
                ->orderByDesc('id')
                ->limit(5)
                ->get();
        }
        
        // Data dasar pengguna.
        $dashboardData = [
            'username' => $user->name,
            'role' => $user->role,
            'isActive' => $user->is_active,
        ];

        // Mengambil data pengajuan khusus Dashboard User.
        if ($requiredRole === 'user') {

            $userApplications = Application::where('user_id', $user->id);

            $dashboardData['totalApplications'] = (clone $userApplications)->count();

            $dashboardData['pendingApplications'] = (clone $userApplications)
                ->where('status', 'pending')
                ->count();

            $dashboardData['processingApplications'] = (clone $userApplications)
                ->where('status', 'in_selection')
                ->count();

            $dashboardData['completedApplications'] = (clone $userApplications)
                ->whereIn('status', ['accepted', 'rejected', 'completed'])
                ->count();

            // Mengambil lima pengajuan terbaru.
            $dashboardData['latestApplications'] = (clone $userApplications)
                ->with(['internshipDetail', 'jobDetail'])
                ->orderByDesc('submitted_at')
                ->orderByDesc('id')
                ->limit(5)
                ->get();
        }

        return view($view, $dashboardData);

    }
}
