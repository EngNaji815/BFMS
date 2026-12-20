<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Customer;
use App\Models\Manager;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index()
{
    $projects = Project::with(['customer', 'manager'])
        ->latest()
        ->paginate(10);

    $customers = Customer::orderBy('First_name')->get();

    $managers = Manager::orderBy('First_name')->get();

    return view('admin.Manage_Projects.index',compact(['projects','customers','managers']));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_code' => 'required|string|max:255|unique:projects,project_code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',

            'customer_id' => 'required|exists:customers,id',
            'manager_id' => 'required|exists:managers,id',

            'planned_start_date' => 'required|date',
            'planned_end_date' => 'nullable|date|after_or_equal:planned_start_date',

            'status' => 'required|in:Pending,In Progress,Completed,On Hold,Cancelled',

            'estimated_budget' => 'nullable|numeric|min:0',
        ]);

        Project::create($validated);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project created successfully.');
    }

    public function update(Request $request, Project $project)
{
    $validated = $request->validate([
        'project_code' => 'required|string|max:255|unique:projects,project_code,' . $project->id,
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'location' => 'nullable|string|max:255',

        'customer_id' => 'required|exists:customers,id',
        'manager_id' => 'required|exists:managers,id',

        'planned_start_date' => 'required|date',
        'planned_end_date' => 'nullable|date|after_or_equal:planned_start_date',

        'status' => 'required|in:Pending,In Progress,Completed,On Hold',

        'estimated_budget' => 'nullable|numeric|min:0',
    ]);

    $project->update($validated);

    return redirect()
        ->route('projects.index')
        ->with('success', 'Project updated successfully.');
}

public function destroy(Project $project)
{
    $project->delete();

    return redirect()
        ->route('projects.index')
        ->with('success', 'Project deleted successfully.');
}
}