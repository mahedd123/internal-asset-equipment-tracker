
@extends('layouts.app')

@section('title', 'Assign Asset')

@section('content')

<div class="max-w-3xl mx-auto bg-white shadow rounded-lg p-8">

    <h2 class="text-2xl font-bold text-gray-800 mb-6">
        Assign Asset to Employee
    </h2>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.assignments.store') }}" method="POST">
        @csrf

        <div class="mb-5">
            <label class="block font-semibold mb-2">Select Asset</label>

            <select name="asset_id" required
                    class="w-full border rounded px-4 py-2">
                <option value="">-- Select Asset --</option>

                @foreach($assets as $asset)
                    <option value="{{ $asset->id }}"
                        {{ old('asset_id') == $asset->id ? 'selected' : '' }}>
                        {{ $asset->asset_tag }} - {{ $asset->name }}
                    </option>
                @endforeach
            </select>

            @if($assets->isEmpty())
                <p class="text-red-600 text-sm mt-2">
                    No available assets found.
                </p>
            @endif
        </div>

        <div class="mb-5">
            <label class="block font-semibold mb-2">Select Employee</label>

            <select name="employee_id" required
                    class="w-full border rounded px-4 py-2">
                <option value="">-- Select Employee --</option>

                @foreach($employees as $employee)
                    <option value="{{ $employee->id }}"
                        {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                        {{ $employee->employee_code }} -
                        {{ $employee->first_name }} {{ $employee->last_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-5">
            <label class="block font-semibold mb-2">Assigned Date</label>

            <input type="datetime-local"
                   name="assigned_at"
                   value="{{ old('assigned_at', now()->format('Y-m-d\TH:i')) }}"
                   required
                   class="w-full border rounded px-4 py-2">
        </div>

        <div class="mb-5">
            <label class="block font-semibold mb-2">
                Condition on Assignment
            </label>

            <select name="condition_on_assignment"
                    class="w-full border rounded px-4 py-2">
                <option value="">-- Select Condition --</option>
                <option value="Excellent">Excellent</option>
                <option value="Good">Good</option>
                <option value="Fair">Fair</option>
            </select>
        </div>

        <div class="mb-6">
            <label class="block font-semibold mb-2">Notes</label>

            <textarea name="notes" rows="3"
                      class="w-full border rounded px-4 py-2">{{ old('notes') }}</textarea>
        </div>

        <div class="flex gap-3">
            <button type="submit"
                    @if($assets->isEmpty() || $employees->isEmpty()) disabled @endif
                    class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 disabled:opacity-50">
                Assign Asset
            </button>

            <a href="{{ route('admin.assignments.index') }}"
               class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                Cancel
            </a>
        </div>

    </form>
</div>

@endsection
