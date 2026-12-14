<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Asset | Asset Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen">

<nav class="bg-slate-900 text-white p-5 flex justify-between">
    <h1 class="text-xl font-bold">Asset Tracker</h1>
    <a href="{{ route('admin.assets.index') }}">Back to Assets</a>
</nav>

<div class="max-w-4xl mx-auto p-8">
    <div class="bg-white rounded-xl shadow p-8">

        <h2 class="text-2xl font-bold mb-6">Edit Asset</h2>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded mb-5">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.assets.update', $asset) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block mb-2 font-medium">Asset Tag *</label>
                    <input type="text" name="asset_tag"
                        value="{{ old('asset_tag', $asset->asset_tag) }}"
                        required class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block mb-2 font-medium">Asset Name *</label>
                    <input type="text" name="name"
                        value="{{ old('name', $asset->name) }}"
                        required class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block mb-2 font-medium">Category *</label>
                    <select name="category_id" required class="w-full border rounded-lg p-3">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $asset->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block mb-2 font-medium">Serial Number</label>
                    <input type="text" name="serial_number"
                        value="{{ old('serial_number', $asset->serial_number) }}"
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block mb-2 font-medium">Brand</label>
                    <input type="text" name="brand"
                        value="{{ old('brand', $asset->brand) }}"
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block mb-2 font-medium">Model</label>
                    <input type="text" name="model"
                        value="{{ old('model', $asset->model) }}"
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block mb-2 font-medium">Purchase Date</label>
                    <input type="date" name="purchase_date"
                        value="{{ old('purchase_date', $asset->purchase_date?->format('Y-m-d')) }}"
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block mb-2 font-medium">Purchase Cost</label>
                    <input type="number" step="0.01" min="0" name="purchase_cost"
                        value="{{ old('purchase_cost', $asset->purchase_cost) }}"
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block mb-2 font-medium">Location</label>
                    <select name="location_id" class="w-full border rounded-lg p-3">
                        <option value="">Select Location</option>
                        @foreach($locations as $location)
                            <option value="{{ $location->id }}"
                                {{ old('location_id', $asset->location_id) == $location->id ? 'selected' : '' }}>
                                {{ $location->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block mb-2 font-medium">Status *</label>
                    <select name="status" required class="w-full border rounded-lg p-3">
                        @foreach(['available', 'assigned', 'maintenance', 'retired'] as $status)
                            <option value="{{ $status }}"
                                {{ old('status', $asset->status) == $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block mb-2 font-medium">Description</label>
                    <textarea name="description" rows="3"
                        class="w-full border rounded-lg p-3">{{ old('description', $asset->description) }}</textarea>
                </div>

            </div>

            <div class="flex gap-3 mt-8">
                <button type="submit"
                    class="bg-blue-600 text-white px-6 py-3 rounded-lg">
                    Update Asset
                </button>

                <a href="{{ route('admin.assets.index') }}"
                    class="bg-gray-200 px-6 py-3 rounded-lg">
                    Cancel
                </a>
            </div>

        </form>
    </div>
</div>

</body>
</html>