
@extends('layouts.app')

@section('title', 'Asset Assignments')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">
        Asset Assignments
    </h2>

    <a href="{{ route('admin.assignments.create') }}"
       class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
        + Assign Asset
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        {{ $errors->first() }}
    </div>
@endif

<div class="bg-white shadow rounded-lg overflow-x-auto">
    <table class="w-full text-left">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-4">Asset</th>
                <th class="p-4">Employee</th>
                <th class="p-4">Assigned Date</th>
                <th class="p-4">Returned Date</th>
                <th class="p-4">Status</th>
                <th class="p-4">Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($assignments as $assignment)
                <tr class="border-b">
                    <td class="p-4">
                        {{ $assignment->asset->asset_tag ?? 'N/A' }}
                        <br>
                        <span class="text-gray-500 text-sm">
                            {{ $assignment->asset->name ?? '' }}
                        </span>
                    </td>

                    <td class="p-4">
                        {{ $assignment->employee->first_name ?? '' }}
                        {{ $assignment->employee->last_name ?? '' }}
                    </td>

                    <td class="p-4">
                        {{ $assignment->assigned_at?->format('Y-m-d') }}
                    </td>

                    <td class="p-4">
                        {{ $assignment->returned_at?->format('Y-m-d') ?? '-' }}
                    </td>

                    <td class="p-4">
                        @if($assignment->returned_at)
                            <span class="text-green-600 font-semibold">Returned</span>
                        @else
                            <span class="text-blue-600 font-semibold">Assigned</span>
                        @endif
                    </td>

                    <td class="p-4">
                        @if(!$assignment->returned_at)
                            <form action="{{ route('admin.assignments.return', $assignment) }}"
                                  method="POST">
                                @csrf

                                <input type="hidden" name="returned_at"
                                       value="{{ now()->format('Y-m-d\TH:i') }}">

                                <button type="submit"
                                        class="bg-green-600 text-white px-3 py-2 rounded hover:bg-green-700">
                                    Return Asset
                                </button>
                            </form>
                        @else
                            <span class="text-gray-500">Completed</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-6 text-center text-gray-500">
                        No asset assignments found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
