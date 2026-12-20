<?php
namespace App\Http\Controllers\Manager;
use App\Http\Controllers\Controller;
use App\Models\Manager;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;

class ManagerDashboardController extends Controller
{
    public function index()
    {

       $manager = Manager::where('user_id', Auth::id())->firstOrFail();

        // Count projects assigned to this manager
        $projectsCount = $manager->projects()->count();

        // Count employees working in these projects
        $employeesCount = Employee::whereHas('project', function ($query) use ($manager) {
            $query->where('manager_id', $manager->id);
        })->count();

        return view('manager.dashboard', compact(
            'manager',
            'projectsCount',
            'employeesCount'
        ));
    }
}