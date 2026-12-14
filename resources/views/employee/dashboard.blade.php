
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard | Asset Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">

    <nav class="bg-slate-900 text-white px-8 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold">Asset Tracker</h1>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="bg-red-500 px-4 py-2 rounded-lg">Logout</button>
        </form>
    </nav>

    <main class="p-8 max-w-7xl mx-auto">
        <h2 class="text-3xl font-bold text-slate-800">
            Welcome, {{ auth()->user()->name }}!
        </h2>
        <p class="text-slate-500 mt-2">Employee Dashboard</p>

        <div class="bg-white p-6 rounded-xl shadow mt-8">
            <h3 class="text-xl font-semibold mb-4">My Assigned Assets</h3>

            @if($employee && $employee->assignments->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-slate-100">
                            <tr>
                                <th class="p-3">Asset Tag</th>
                                <th class="p-3">Asset Name</th>
                                <th class="p-3">Category</th>
                                <th class="p-3">Location</th>
                                <th class="p-3">Assigned Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($employee->assignments as $assignment)
                                <tr class="border-b">
                                    <td class="p-3">{{ $assignment->asset->asset_tag }}</td>
                                    <td class="p-3">{{ $assignment->asset->name }}</td>
                                    <td class="p-3">{{ $assignment->asset->category->name ?? 'N/A' }}</td>
                                    <td class="p-3">{{ $assignment->asset->location->name ?? 'N/A' }}</td>
                                    <td class="p-3">{{ $assignment->assigned_at->format('Y-m-d') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-slate-500">No assets are currently assigned to you.</p>
            @endif
        </div>

        <div class="bg-white p-6 rounded-xl shadow mt-6">
            <h3 class="text-xl font-semibold">Maintenance Requests</h3>
            <p class="text-slate-500 mt-2">
                Contact your administrator to report an asset maintenance issue.
            </p>
        </div>
    </main>
</body>
</html>
