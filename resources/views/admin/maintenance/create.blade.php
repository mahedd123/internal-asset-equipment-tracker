
@extends('layouts.app')

@section('title', 'Report Maintenance')

@section('content')

<h2 class="text-2xl font-bold mb-6">Report New Maintenance</h2>

@if($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        {{ $errors->first() }}
    </div>
@endif

<div class="bg-white p-6 rounded-lg shadow max-w-2xl">

    <form action="{{ route('admin.maintenance.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block font-medium mb-2">Select Asset</label>

            <select name="asset_id" class="w-full border p-3 rounded" required>
                <option value="">Select Asset</option>

                @foreach($assets as $asset)
                    <option value="{{ $asset->id }}">
                        {{ $asset->asset_tag }} - {{ $asset->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-medium mb-2">Maintenance Title</label>
            <input type="text" name="title"
                   class="w-full border p-3 rounded"
                   placeholder="e.g. Laptop screen issue"
                   value="{{ old('title') }}" required>
        </div>

        <div class="mb-4">
            <label class="block font-medium mb-2">Description</label>
            <textarea name="description" rows="3"
                      class="w-full border p-3 rounded">{{ old('description') }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block font-medium mb-2">Reported Date</label>
            <input type="datetime-local" name="reported_at"
                   class="w-full border p-3 rounded"
                   value="{{ now()->format('Y-m-d\TH:i') }}" required>
        </div>

        <div class="flex gap-3">
            <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded">
                Submit Request
            </button>

            <a href="{{ route('admin.maintenance.index') }}"
               class="bg-gray-300 px-5 py-2 rounded">
                Cancel
            </a>
        </div>

    </form>
</div>

@endsection
