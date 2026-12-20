
@extends('layouts.Manager-Master')

@section('title', 'Manager Dashboard')

@section('page-title', 'Manager Dashboard')

@section('content')

<div class="mb-7">
    <h1 class="text-2xl font-bold text-slate-900">
        Project Operations
    </h1>

    <p class="mt-1 text-sm text-slate-500">
        Monitor your assigned projects and employees.
    </p>
</div>

<div class="grid gap-5 md:grid-cols-2">

    {{-- Assigned Projects --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5">
        <p class="text-sm text-slate-500">Assigned Projects</p>

        <h3 class="mt-2 text-3xl font-semibold text-slate-900">
            {{ $projectsCount }}
        </h3>
    </div>

    {{-- Assigned Employees --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5">
        <p class="text-sm text-slate-500">Assigned Employees</p>

        <h3 class="mt-2 text-3xl font-semibold text-slate-900">
            {{ $employeesCount }}
        </h3>
    </div>

</div>

@endsection
