<?php
namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class EmployeeTaskController extends Controller
{
    public function complete(Task $task)
    {
        // Get the currently authenticated employee
        $employee = Employee::where('user_id', Auth::id())
            ->firstOrFail();

        // Ensure the task belongs to this employee
        $task = $employee->tasks()
            ->whereKey($task->id)
            ->firstOrFail();

        // Only Pending or In Progress tasks can be completed
        if (! in_array($task->status, ['Pending', 'In Progress'])) {
            return redirect()->back()->with(
                'error',
                'This task cannot be completed.'
            );
        }

        // Complete the task
        $task->update([
            'status' => 'Completed',
            'completed_at' => now(),
        ]);

        return redirect()->back()->with(
            'success',
            'Task completed successfully!'
        );
    }
}
