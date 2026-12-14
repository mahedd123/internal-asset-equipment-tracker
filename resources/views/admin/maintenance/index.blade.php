
@extends('layouts.app')

@section('title', 'Maintenance Management')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Maintenance Management</h2>

    <a href="{{ route('admin.maintenance.create') }}"
       class="bg-blue-600 text-white px-5 py-2 rounded">
        + New Maintenance
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white shadow rounded-lg overflow-x-auto">
    <table class="w-full text-left">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-4">Asset</th>
                <th class="p-4">Title</th>
                <th class="p-4">Reported Date</th>
                <th class="p-4">Status</th>
                <th class="p-4">Update Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($records as $record)
                <tr class="border-b">
                    <td class="p-4">
                        {{ $record->asset->asset_tag ?? 'N/A' }}
                    </td>

                    <td class="p-4">{{ $record->title }}</td>

                    <td class="p-4">
                        {{ $record->reported_at?->format('Y-m-d') }}
                    </td>

                    <td class="p-4">
                        {{ ucfirst(str_replace('_', ' ', $record->status)) }}
                    </td>

                    <td class="p-4">
                        @if($record->status !== 'completed')
                            <form action="{{ route('admin.maintenance.status', $record) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')

                                <select name="status" class="border p-2 rounded">
                                    <option value="reported">Reported</option>
                                    <option value="in_progress">In Progress</option>
                                    <option value="completed">Completed</option>
                                </select>

                                <button class="bg-green-600 text-white px-3 py-2 rounded">
                                    Update
                                </button>
                            </form>
                        @else
                            <span class="text-green-600">Completed</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-6 text-center text-gray-500">
                        No maintenance records found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
