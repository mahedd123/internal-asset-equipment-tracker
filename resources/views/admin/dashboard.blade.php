
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Asset Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen">

    <nav class="bg-slate-900 text-white px-8 py-4 flex flex-wrap justify-between items-center gap-4">
        <h1 class="text-xl font-bold">Asset Tracker</h1>

        <div class="flex flex-wrap items-center gap-5">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-300">Dashboard</a>
            <a href="{{ route('admin.assets.index') }}" class="hover:text-blue-300">Assets</a>
            <a href="{{ route('admin.employees.index') }}" class="hover:text-blue-300">Employees</a>
            <a href="{{ route('admin.assignments.index') }}" class="hover:text-blue-300">Assignments</a>
            <a href="{{ route('admin.maintenance.index') }}" class="hover:text-blue-300">Maintenance</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="bg-red-500 px-4 py-2 rounded-lg hover:bg-red-600">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="p-8 max-w-7xl mx-auto">

        <h2 class="text-3xl font-bold text-slate-800">
            Welcome, {{ auth()->user()->name }}!
        </h2>

        <p class="text-slate-500 mt-2">
            Internal Asset & Equipment Management System
        </p>

        <h3 class="text-xl font-semibold text-slate-800 mt-8 mb-4">
            Management Modules
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <a href="{{ route('admin.assets.index') }}"
               class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h3 class="text-lg font-semibold text-blue-700">Asset Management</h3>
                <p class="text-slate-500 mt-2">Manage company assets and equipment.</p>
                <p class="text-blue-600 mt-4 font-medium">View Assets →</p>
            </a>

            <a href="{{ route('admin.employees.index') }}"
               class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h3 class="text-lg font-semibold text-blue-700">Employee Management</h3>
                <p class="text-slate-500 mt-2">Manage employee information.</p>
                <p class="text-blue-600 mt-4 font-medium">View Employees →</p>
            </a>

            <a href="{{ route('admin.assignments.index') }}"
               class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h3 class="text-lg font-semibold text-blue-700">Asset Assignments</h3>
                <p class="text-slate-500 mt-2">Assign assets to employees and manage returns.</p>
                <p class="text-blue-600 mt-4 font-medium">View Assignments →</p>
            </a>

            <a href="{{ route('admin.maintenance.index') }}"
               class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h3 class="text-lg font-semibold text-blue-700">Maintenance Management</h3>
                <p class="text-slate-500 mt-2">Track and update asset maintenance records.</p>
                <p class="text-blue-600 mt-4 font-medium">View Maintenance →</p>
            </a>

        </div>

    </main>

</body>
</html>
