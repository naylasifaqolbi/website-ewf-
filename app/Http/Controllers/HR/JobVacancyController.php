<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\JobVacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class JobVacancyController extends Controller
{
    public function index(Request $request): View
    {
        $query = JobVacancy::with('creator');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $vacancies = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('hr.vacancies.index', compact('vacancies'));
    }

    public function create(): View
    {
        return view('hr.vacancies.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'quota' => 'required|integer|min:1|max:10000',
            'deadline' => 'nullable|date|after_or_equal:today',
            'status' => ['required', Rule::in(['open', 'closed'])],
        ]);

        $validated['created_by'] = Auth::id();

        JobVacancy::create($validated);

        return redirect()
            ->route('hr.vacancies.index')
            ->with('success', 'Lowongan berhasil ditambahkan.');
    }

    public function edit(JobVacancy $vacancy): View
    {
        return view('hr.vacancies.edit', compact('vacancy'));
    }

    public function update(
        Request $request,
        JobVacancy $vacancy
    ): RedirectResponse {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'quota' => 'required|integer|min:1|max:10000',
            'deadline' => 'nullable|date',
            'status' => ['required', Rule::in(['open', 'closed'])],
        ]);

        $vacancy->update($validated);

        return redirect()
            ->route('hr.vacancies.index')
            ->with('success', 'Informasi lowongan berhasil diperbarui.');
    }

    public function destroy(JobVacancy $vacancy): RedirectResponse
    {
        $vacancy->delete();

        return redirect()
            ->route('hr.vacancies.index')
            ->with('success', 'Lowongan berhasil dihapus.');
    }

    public function updateStatus(
        Request $request,
        JobVacancy $vacancy
    ): RedirectResponse {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['open', 'closed'])],
        ]);

        $vacancy->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Status lowongan berhasil diperbarui.');
    }
}
