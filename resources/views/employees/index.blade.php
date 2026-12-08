@extends('layouts.app')

@section('title', 'Employee List - Employee Management System')

@section('content')

<div class="mb-8 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Employee Management</h2>
        <p class="text-sm text-slate-500 mt-1">Manage and monitor employee information.</p>
    </div>

    <div class="flex items-center gap-4">
        <div class="bg-blue-50 text-blue-700 px-4 py-2 rounded-lg text-sm">
            Total Employees: {{ $employees->count() }}
        </div>
        <a href="{{ route('employees.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
            + Add Employee
        </a>
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

    <div class="px-6 py-4 border-b border-slate-200">
        <h3 class="font-semibold text-slate-800">Employee List</h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-6 py-4 font-semibold">Employee Code</th>
                    <th class="px-6 py-4 font-semibold">Full Name</th>
                    <th class="px-6 py-4 font-semibold">Email</th>
                    <th class="px-6 py-4 font-semibold">Division</th>
                    <th class="px-6 py-4 font-semibold">Position</th>
                    <th class="px-6 py-4 font-semibold">Regional</th>
                    <th class="px-6 py-4 font-semibold">Status</th>
                    <th class="px-6 py-4 font-semibold text-right">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse ($employees as $employee)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 font-medium text-slate-700">{{ $employee->employee_code }}</td>
                        <td class="px-6 py-4">{{ $employee->fullname }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $employee->email }}</td>
                        <td class="px-6 py-4">{{ $employee->division?->name ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $employee->position?->name ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $employee->regional?->name ?? '-' }}</td>
                        <td class="px-6 py-4">
                            @if ($employee->employment_status === 'active')
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">Active</span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                                    {{ ucfirst($employee->employment_status) }}
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('employees.edit', $employee->id) }}"
                                   class="text-blue-600 hover:underline">Edit</a>

                                {{-- Hapus dengan konfirmasi --}}
                                <form action="{{ route('employees.destroy', $employee->id) }}" method="POST"
                                      data-confirm="Delete {{ $employee->fullname }}?"
                                      onsubmit="return confirmAction(this.dataset.confirm)">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-slate-500">No employee records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
