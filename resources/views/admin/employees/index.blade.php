@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Employee Management</h1>

        <a href="{{ route('admin.employees.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">
            Add New Employee
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Employee Code</th>
                    <th class="p-3">Name</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Department</th>
                    <th class="p-3">Job Title</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($employees as $employee)
                    <tr class="border-t">
                        <td class="p-3">{{ $employee->employee_code }}</td>
                        <td class="p-3">
                            {{ $employee->first_name }} {{ $employee->last_name }}
                        </td>
                        <td class="p-3">{{ $employee->email }}</td>
                        <td class="p-3">
                            {{ $employee->department->name ?? 'N/A' }}
                        </td>
                        <td class="p-3">{{ $employee->job_title ?? 'N/A' }}</td>
                        <td class="p-3">{{ ucfirst($employee->employment_status) }}</td>

                        <td class="p-3 whitespace-nowrap">
                            <a href="{{ route('admin.employees.edit', $employee) }}"
                               class="text-blue-600 mr-3">
                                Edit
                            </a>

                            <form action="{{ route('admin.employees.destroy', $employee) }}"
                                  method="POST"
                                  class="inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        onclick="return confirm('Delete this employee?')"
                                        class="text-red-600">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-5 text-center text-gray-500">
                            No employees found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection