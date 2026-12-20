<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;

class EmployeeDashboardController extends Controller
{
    public function index()
    {
        $employee = Employee::where('user_id', Auth::id())
            ->with([
                'project.manager',
                'tasks' => function ($query) {
                    $query->latest();
                },
            ])
            ->firstOrFail();

        $tasks = $employee->tasks;

        $statistics = [
            'total' => $tasks->count(),

            'pending' => $tasks->where('status', 'Pending')->count(),

            'in_progress' => $tasks->where('status', 'In Progress')->count(),

            'completed' => $tasks->where('status', 'Completed')->count(),

            'overdue' => $tasks->filter(function ($task) {
                return $task->status !== 'Completed'
                    && $task->status !== 'Cancelled'
                    && $task->due_date
                    && $task->due_date->lt(today());
            })->count(),
        ];

        return view('employee.dashboard', compact(
            'employee',
            'tasks',
            'statistics'
        ));
    }
}