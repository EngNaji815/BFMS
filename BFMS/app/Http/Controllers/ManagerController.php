<?php

namespace App\Http\Controllers;

use App\Models\Manager;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ManagerController extends Controller
{
     public function index()
{
    $Managers = Manager::with('user')->latest()->get();

    return view('admin.Manage_Managers.index', compact('Managers'));
}


    public function store(Request $request)
    {
        $validated = $request->validate([
            'First_name' => ['required', 'string', 'max:255'],
            'Last_name' => ['required', 'string', 'max:255'],


            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'address' => [
                'nullable',
                'string',
                'max:255',
            ],

            'birth_date' => [
                'nullable',
                'date',
                'before:today',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],

        ]);

        DB::transaction(function () use ($validated) {

            $user = User::create([
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'manager',
                'is_active' => true,
            ]);

            Manager::create([
                'user_id' => $user->id,
                'First_name' => $validated['First_name'],
                'Last_name' => $validated['Last_name'],
                'address' => $validated['address'] ?? null,
                'birth_date' => $validated['birth_date'] ?? null,
                'phone' => $validated['phone'] ?? null,
            ]);
        });

        return redirect()
            ->route('managers.index')
            ->with('success', 'Manager created successfully.');
    }


    public function show(Manager $Manager)
    {
        $Manager->load('user');

        return view('Managers.show', compact('Manager'));
    }




    public function update(Request $request, Manager $Manager)
    {
        $validated = $request->validate([
            'First_name' => ['required', 'string', 'max:255'],
            'Last_name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($Manager->user_id),
            ],

            'address' => [
                'nullable',
                'string',
                'max:255',
            ],

            'birth_date' => [
                'nullable',
                'date',
                'before:today',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],

        ]);

        DB::transaction(function () use ($validated, $Manager) {

            $Manager->update([
                'First_name' => $validated['First_name'],
                'Last_name' => $validated['Last_name'],
                'address' => $validated['address'] ?? null,
                'birth_date' => $validated['birth_date'] ?? null,
                'phone' => $validated['phone'] ?? null,
            ]);

            $Manager->user->update([
                'email' => $validated['email'],
            ]);
        });

        return redirect()
            ->route('managers.index')
            ->with('success', 'Manager updated successfully.');
    }


    public function destroy(Manager $Manager)
    {
        DB::transaction(function () use ($Manager) {

            $user = $Manager->user;

            $Manager->delete();

            if ($user) {
                $user->delete();
            }
        });

        return redirect()
            ->route('managers.index')
            ->with('success', 'Manager deleted successfully.');
    }
}