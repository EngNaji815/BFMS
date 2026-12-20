<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::with('user')->latest()->get();

        return view('admin.Manage_Customers.index', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'First_name' => ['required', 'string', 'max:255'],
            'Last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'customer',
                'is_active' => $validated['is_active'] ?? true,
            ]);

            Customer::create([
                'user_id' => $user->id,
                'First_name' => $validated['First_name'],
                'Last_name' => $validated['Last_name'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'birth_date' => $validated['birth_date'] ?? null,
            ]);
        });

        return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer)
    {
        $customer->load('user');

        return redirect()->route('customers.index')->with('success', 'Customer details loaded successfully.');
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'First_name' => ['required', 'string', 'max:255'],
            'Last_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($customer->user_id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated, $customer) {
            $customer->update([
                'First_name' => $validated['First_name'],
                'Last_name' => $validated['Last_name'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'birth_date' => $validated['birth_date'] ?? null,
            ]);

            if ($customer->user) {
                $customer->user->update([
                    'email' => $validated['email'],
                    'is_active' => $validated['is_active'] ?? $customer->user->is_active,
                ]);
            }
        });

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        DB::transaction(function () use ($customer) {
            $user = $customer->user;

            $customer->delete();

            if ($user) {
                $user->delete();
            }
        });

        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }
}