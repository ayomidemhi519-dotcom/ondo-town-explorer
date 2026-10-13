
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ondo Town Explorer | Admin Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800">

    <div class="min-h-screen md:flex">

        <!-- Sidebar -->
        <aside class="w-full bg-slate-900 text-white md:min-h-screen md:w-64">

            <div class="border-b border-slate-700 p-6">
                <h1 class="text-xl font-bold">ONDO EXPLORER</h1>
                <p class="mt-1 text-sm text-slate-400">
                    Super Admin Panel
                </p>
            </div>

            <nav class="space-y-2 p-4">

                <a href="/admin/dashboard"
                   class="block rounded-lg bg-blue-600 px-4 py-3 font-medium">
                    Dashboard
                </a>

                <a href="/places"
                   class="block rounded-lg px-4 py-3 text-slate-300 hover:bg-slate-800 hover:text-white">
                    Manage Places
                </a>

                <a href="/places/create"
                   class="block rounded-lg px-4 py-3 text-slate-300 hover:bg-slate-800 hover:text-white">
                    Add New Place
                </a>

                <form action="/admin/logout" method="POST" class="pt-4">
                    @csrf

                    <button type="submit"
                            class="w-full rounded-lg px-4 py-3 text-left text-red-300 hover:bg-slate-800">
                        Logout
                    </button>
                </form>

            </nav>
        </aside>

        <!-- Main Content -->
        <main class="min-w-0 flex-1 p-6 md:p-10">

            <!-- Page Heading -->
            <header class="mb-8">
                <p class="text-sm font-medium text-blue-600">
                    ADMINISTRATION
                </p>

                <h2 class="mt-2 text-3xl font-bold text-slate-900">
                    Dashboard Overview
                </h2>

                <p class="mt-2 text-slate-500">
                    Welcome to your Ondo Town Explorer dashboard.
                </p>
            </header>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

                <!-- Total Places -->
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">
                            Total Places
                        </p>

                        <span class="rounded-lg bg-blue-100 px-3 py-2 text-blue-700">
                            Places
                        </span>
                    </div>

                    <h3 class="mt-4 text-4xl font-bold text-slate-900">
                        {{ $totalPlaces }}
                    </h3>

                    <p class="mt-3 text-sm text-slate-500">
                        Places saved in your database
                    </p>
                </div>

                <!-- Manage Places -->
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">
                        Place Management
                    </p>

                    <h3 class="mt-4 text-2xl font-bold text-slate-900">
                        Manage Places
                    </h3>

                    <a href="/places"
                       class="mt-4 inline-block font-medium text-blue-600 hover:text-blue-800">
                        View All Places →
                    </a>
                </div>

                <!-- Add Place -->
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">
                        Quick Action
                    </p>

                    <h3 class="mt-4 text-2xl font-bold text-slate-900">
                        Add a Place
                    </h3>

                    <a href="/places/create"
                       class="mt-4 inline-block rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">
                        + Add New Place
                    </a>
                </div>

            </div>

            <!-- Recent Places Table -->
            <section class="mt-8 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">

                <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-slate-900">
                            Recent Places
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            The latest places added to Ondo Town Explorer.
                        </p>
                    </div>

                    <a href="/places"
                       class="font-medium text-blue-600 hover:text-blue-800">
                        View All →
                    </a>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead>
                            <tr class="border-b border-slate-200 text-sm text-slate-500">
                                <th class="px-4 py-3">Place Name</th>
                                <th class="px-4 py-3">Location</th>
                                <th class="px-4 py-3">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($places as $place)

                                <tr class="border-b border-slate-100 hover:bg-slate-50">

                                    <td class="px-4 py-4 font-medium text-slate-800">
                                        {{ $place->name }}
                                    </td>

                                    <td class="px-4 py-4 text-slate-600">
                                        {{ $place->location }}
                                    </td>

                                    <td class="px-4 py-4">
                                        <a href="/places/{{ $place->id }}/edit"
                                           class="font-medium text-blue-600 hover:text-blue-800">
                                            Edit
                                        </a>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="3"
                                        class="px-4 py-8 text-center text-slate-500">
                                        No places have been added yet.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>

            <!-- Welcome Section -->
            <section class="mt-8 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">

                <h3 class="text-xl font-bold text-slate-900">
                    Explore and Manage Ondo Town
                </h3>

                <p class="mt-2 leading-7 text-slate-600">
                    Use this dashboard to add new destinations, update existing
                    places, and manage information about interesting locations
                    in Ondo Town.
                </p>

                <a href="/places"
                   class="mt-5 inline-block rounded-lg border border-slate-300 px-5 py-3 font-medium hover:bg-slate-50">
                    View Places
                </a>

            </section>

            <!-- Footer -->
            <footer class="mt-8 pb-4 text-center text-sm text-slate-500">
                &copy; {{ date('Y') }} Ondo Town Explorer. All rights reserved.
            </footer>

        </main>

    </div>

</body>
</html>
