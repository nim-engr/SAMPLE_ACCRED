<?php

namespace App\Http\Controllers;

use App\Models\AccreditationProject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AccreditationProjectController extends Controller
{
    public function index()
    {
        Gate::authorize('view-accreditation-projects');

        $projects = AccreditationProject::latest()->paginate(10);

        return view('accreditation_projects.index', compact('projects'));
    }

    public function create()
    {
        Gate::authorize('manage-accreditation-projects');

        return view('accreditation_projects.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('manage-accreditation-projects');

        $validated = $request->validate([
            'major_project_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'date_start' => ['nullable', 'date'],
            'date_end' => ['nullable', 'date', 'after_or_equal:date_start'],
            'instruments_link' => ['nullable', 'url', 'max:2048'],
            'supporting_documents_link' => ['nullable', 'url', 'max:2048'],
        ]);

        $validated['created_by'] = auth()->id();

        AccreditationProject::create($validated);

        return redirect()
            ->route('accreditation-projects.index')
            ->with('success', 'Accreditation project created successfully.');
    }

    public function edit(AccreditationProject $accreditationProject)
    {
        Gate::authorize('manage-accreditation-projects');

        return view('accreditation_projects.edit', compact('accreditationProject'));
    }

    public function update(Request $request, AccreditationProject $accreditationProject)
    {
        Gate::authorize('manage-accreditation-projects');

        $validated = $request->validate([
            'major_project_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'date_start' => ['nullable', 'date'],
            'date_end' => ['nullable', 'date', 'after_or_equal:date_start'],
            'instruments_link' => ['nullable', 'url', 'max:2048'],
            'supporting_documents_link' => ['nullable', 'url', 'max:2048'],
        ]);

        $accreditationProject->update($validated);

        return redirect()
            ->route('accreditation-projects.index')
            ->with('success', 'Accreditation project updated successfully.');
    }

    public function destroy(AccreditationProject $accreditationProject)
    {
        Gate::authorize('manage-accreditation-projects');

        $accreditationProject->delete();

        return redirect()
            ->route('accreditation-projects.index')
            ->with('success', 'Accreditation project deleted successfully.');
    }
}