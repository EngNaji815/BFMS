<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Manager;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    private function getManager()
    {
        return Manager::where('user_id', Auth::id())->firstOrFail();
    }

    private function getAuthorizedProject(Project $project)
    {
        return $this->getManager()
            ->projects()
            ->whereKey($project->id)
            ->firstOrFail();
    }

    // Create a new task
    public function store(Request $request, Project $project)
    {
        $project = $this->getAuthorizedProject($project);

        $validated = $request->validate([
            'employee_id' => [
                'required',
                'integer',
                Rule::exists('employees', 'id')
                    ->where('project_id', $project->id),
            ],

            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],

            'priority' => [
                'required',
                Rule::in(['Low', 'Medium', 'High']),
            ],

            'status' => [
                'required',
                Rule::in(['Pending', 'In Progress', 'Completed', 'Cancelled']),
            ],

            'start_date' => ['nullable', 'date', 'before_or_equal:due_date'],
            'due_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        $validated['completed_at'] =
            $validated['status'] === 'Completed' ? now() : null;

        $project->tasks()->create($validated);

        return redirect()->back()->with(
            'success',
            'Task created successfully.'
        );
    }

    public function update(Request $request, Project $project, Task $task)
    {
        $project = $this->getAuthorizedProject($project);

        // Ensure the task belongs to this project
        $task = $project->tasks()
            ->whereKey($task->id)
            ->firstOrFail();

        $validated = $request->validate([
            'employee_id' => [
                'required',
                'integer',
                Rule::exists('employees', 'id')
                    ->where('project_id', $project->id),
            ],

            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],

            'priority' => [
                'required',
                Rule::in(['Low', 'Medium', 'High']),
            ],

            'status' => [
                'required',
                Rule::in(['Pending', 'In Progress', 'Completed', 'Cancelled']),
            ],

            'start_date' => ['nullable', 'date', 'before_or_equal:due_date'],
            'due_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        $validated['completed_at'] =
            $validated['status'] === 'Completed'
                ? ($task->completed_at ?? now())
                : null;

        $task->update($validated);

        return redirect()->back()->with(
            'success',
            'Task updated successfully.'
        );
    }

    // Delete a task
    public function destroy(Project $project, Task $task)
    {
        $project = $this->getAuthorizedProject($project);

        // Ensure the task belongs to this project
        $task = $project->tasks()
            ->whereKey($task->id)
            ->firstOrFail();

        $task->delete();

        return redirect()->back()->with(
            'success',
            'Task deleted successfully.'
        );
    }
}