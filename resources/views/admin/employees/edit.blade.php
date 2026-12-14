@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">

    <h1 class="text-2xl font-bold mb-6">Edit Employee</h1>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.employees.update', $employee) }}"
          method="POST"
          class="bg-white shadow rounded-lg p-6 space-y-4">

        @csrf
        @method('PUT')

        <div>
            <label class="block font-medium mb-1">Employee Code</label>
            <input type="text" name="employee_code"
                   value="{{ old('employee_code', $employee->employee_code) }}"
                   class="w-full border rounded p-2" required>
        </div>

        <div>
            <label class="block font-medium mb-1">First Name</label>
            <input type="text" name="first_name"
                   value="{{ old('first_name', $employee->first_name) }}"
                   class="w-full border rounded p-2" required>
        </div>

        <div>
            <label class="block font-medium mb-1">Last Name</label>
            <input type="text" name="last_name"
                   value="{{ old('last_name', $employee->last_name) }}"
                   class="w-full border rounded p-2" required>
        </div>

        <div>
            <label class="block font-medium mb-1">Email</label>
            <input type="email" name="email"
                   value="{{ old('email', $employee->email) }}"
                   class="w-full border rounded p-2" required>
        </div>

        <div>
            <label class="block font-medium mb-1">Phone</label>
            <input type="text" name="phone"
                   value="{{ old('phone', $employee->phone) }}"
                   class="w-full border rounded p-2">
        </div>

        <div>
            <label class="block font-medium mb-1">Job Title</label>
            <input type="text" name="job_title"
                   value="{{ old('job_title', $employee->job_title) }}"
                   class="w-full border rounded p-2">
        </div>

        <div>
            <label class="block font-medium mb-1">Department</label>
            <select name="department_id" class="w-full border rounded p-2">
                <option value="">Select Department</option>

                @foreach($departments as $department)
                    <option value="{{ $department->id }}"
                        {{ old('department_id', $employee->department_id) == $department->id ? 'selected' : '' }}>
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-medium mb-1">Employment Status</label>
            <select name="employment_status"
                    class="w-full border rounded p-2" required>
                <option value="active" {{ old('employment_status', $employee->employment_status) == 'active' ? 'selected' : '' }}>
                    Active
                </option>
                <option value="inactive" {{ old('employment_status', $employee->employment_status) == 'inactive' ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>
        </div>

        <div class="flex gap-3">
            <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded">
                Update Employee
            </button>

            <a href="{{ route('admin.employees.index') }}"
               class="bg-gray-500 text-white px-5 py-2 rounded">
                Cancel
            </a>
        </div>

    </form>
</div>
@endsection