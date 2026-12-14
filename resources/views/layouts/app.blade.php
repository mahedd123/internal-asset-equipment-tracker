
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Asset Tracker')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-blue-900 text-white px-8 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold">Internal Asset Tracker</h1>

        <div class="flex items-center gap-5">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-200">
                Dashboard
            </a>

            <a href="{{ route('admin.assets.index') }}" class="hover:text-blue-200">
                Assets
            </a>

            <a href="{{ route('admin.employees.index') }}" class="hover:text-blue-200">
                Employees
            </a>
            <a href="{{ route('admin.assignments.index') }}" class="hover:text-blue-200">
    Assignments
</a>

<a href="{{ route('admin.maintenance.index') }}" class="hover:text-blue-200">
    Maintenance
</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-600 px-4 py-2 rounded hover:bg-red-700">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto p-8">
        @yield('content')
    </main>

</body>
</html>
