<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
     public function index()
    {
        $admin = Admin::findOrFail(Auth::id());
        $EmployeesCount = Employee::count();
        $CustomersCount = Customer::count();
        $ProjectsCount = Project::count();
        $projects = Project::with(['customer', 'manager'])
            ->latest()
            ->take(5)
            ->get();
        return view('admin.dashboard', compact('admin', 'EmployeesCount', 'CustomersCount', 'ProjectsCount', 'projects'));
    }
}