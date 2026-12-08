@extends('layouts.app')

@section('title', 'Edit Employee - Employee Management System')

@section('content')

<div class="mb-8">
    <a href="{{ route('employees.index') }}" class="text-sm text-blue-600 hover:underline">&larr; Back to Employee List</a>
    <h2 class="text-2xl font-bold mt-4">Edit Employee</h2>
    <p class="text-sm text-slate-500 mt-1">Update information for {{ $employee->fullname }}.</p>
</div>

<form action="{{ route('employees.update', $employee->id) }}" method="POST"
      class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">
    @csrf
    @method('PUT')
    @include('employees._form', ['employee' => $employee])
</form>

@endsection
