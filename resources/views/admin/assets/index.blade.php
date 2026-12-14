<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asset Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">

<nav class="bg-slate-900 text-white p-5 flex justify-between">
    <h1 class="text-xl font-bold">Asset Tracker</h1>

    <div class="flex gap-4">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button>Logout</button>
        </form>
    </div>
</nav>

<div class="p-8">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-3xl font-bold text-slate-800">Asset Management</h2>
            <p class="text-slate-500 mt-2">Manage all company assets</p>
        </div>

        <a href="{{ route('admin.assets.create') }}"
           class="bg-blue-600 text-white px-5 py-3 rounded-lg">
            + Add New Asset
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-x-auto">

        <table class="w-full text-left">
            <thead class="bg-slate-200">
                <tr>
                    <th class="p-4">Asset Tag</th>
                    <th class="p-4">Name</th>
                    <th class="p-4">Category</th>
                    <th class="p-4">Location</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($assets as $asset)
                    <tr class="border-b">
                        <td class="p-4">{{ $asset->asset_tag }}</td>
                        <td class="p-4">{{ $asset->name }}</td>
                        <td class="p-4">{{ $asset->category->name }}</td>
                        <td class="p-4">{{ $asset->location?->name ?? 'Not assigned' }}</td>
                        <td class="p-4">{{ ucfirst($asset->status) }}</td>

                        <td class="p-4 flex gap-3">
                            <a href="{{ route('admin.assets.edit', $asset) }}"
                               class="text-blue-600">Edit</a>

                            <form action="{{ route('admin.assets.destroy', $asset) }}"
                                  method="POST"
                                  onsubmit="return confirm('Delete this asset?')">
                                @csrf
                                @method('DELETE')

                                <button class="text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-500">
                            No assets found. Add your first asset.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>

</body>
</html>