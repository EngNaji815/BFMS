<?php
namespace App\Http\Controllers\Manager;
use App\Http\Controllers\Controller;
use App\Models\Manager;
use App\Models\Employee;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProjectController extends Controller
{
    private function getManager()
    {
        return Manager::where('user_id', Auth::id())->firstOrFail();
    }

    public function index()
    {
        $manager = $this->getManager();

        $projects = $manager->projects()
            ->with(['customer', 'employees'])
            ->latest()
            ->get();

        return view('manager.Projects.index', compact(
            'projects',
            
        ));
    }

    public function assignEmployee(Request $request, Project $project)
    {
        $manager = $this->getManager();

        // Ensure this project belongs to the logged-in manager
        $project = $manager->projects()
            ->whereKey($project->id)
            ->firstOrFail();

        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
        ]);

        DB::transaction(function () use ($validated, $project) {

            $employee = Employee::whereKey($validated['employee_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($employee->project_id !== null) {
                throw ValidationException::withMessages([
                    'employee_id' => 'This employee is already assigned to another project.',
                ]);
            }

            $employee->project()->associate($project);
            $employee->save();
        });

        return redirect()->back()->with(
            'success',
            'Employee assigned to the project successfully.'
        );
    }

    public function removeEmployee(Project $project, Employee $employee)
    {
        $manager = $this->getManager();

        // Verify project ownership
        $project = $manager->projects()
            ->whereKey($project->id)
            ->firstOrFail();

        // Verify employee belongs to this project
        abort_unless(
            $employee->project_id === $project->id,
            404
        );

        $employee->project()->dissociate();
        $employee->save();

        return redirect()->back()->with(
            'success',
            'Employee removed from the project successfully.'
        );
    }
    
     public function show(Project $project)
{
    $manager = $this->getManager();

 $project = $manager->projects()
    ->with([
        'customer',
        'employees',
        'tasks.employee',
    ])
    ->whereKey($project->id)
    ->firstOrFail();

    $availableEmployees = Employee::whereNull('project_id')
        ->orderBy('First_name')
        ->get();

    return view('manager.Projects.show', compact(
        'project',
        'availableEmployees'
    ));
}
}