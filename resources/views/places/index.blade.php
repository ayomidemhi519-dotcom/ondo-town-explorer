
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Places | Ondo Town Explorer</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

    <!-- Header -->
    <header class="bg-slate-900 px-6 py-8 text-white">
        <div class="mx-auto max-w-6xl">
            <h1 class="text-3xl font-bold">Ondo Town Explorer</h1>
            <p class="mt-2 text-slate-300">
                Discover interesting places in Ondo Town.
            </p>
        </div>
    </header>

    <!-- Main Content -->
    <main class="mx-auto max-w-6xl px-6 py-10">

        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">
                    Explore Places
                </h2>
                <p class="mt-1 text-slate-500">
                    Find and manage places around Ondo Town.
                </p>
            </div>

            <a href="/places/create"
               class="inline-block rounded-lg bg-blue-600 px-5 py-3 text-center font-medium text-white hover:bg-blue-700">
                + Add a New Place
            </a>
        </div>

        <!-- Search Form -->
        <form action="/places" method="GET"
              class="mb-8 flex flex-col gap-3 sm:flex-row">

            <input
                type="text"
                name="search"
                value="{{ $search ?? '' }}"
                placeholder="Search by place name or location..."
                class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
            >

            <button type="submit"
                    class="rounded-lg bg-slate-900 px-6 py-3 font-medium text-white hover:bg-slate-700">
                Search
            </button>

            @if (!empty($search))
                <a href="/places"
                   class="rounded-lg border border-slate-300 bg-white px-6 py-3 text-center font-medium hover:bg-slate-50">
                    Clear
                </a>
            @endif

        </form>

        <!-- Places List -->
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">

            @forelse ($places as $place)

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">

                    <h3 class="text-xl font-bold text-slate-900">
                        {{ $place->name }}
                    </h3>

                    <p class="mt-3 leading-6 text-slate-600">
                        {{ $place->description }}
                    </p>

                    <div class="mt-4 rounded-lg bg-slate-50 p-3">
                        <p class="text-sm text-slate-500">Location</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $place->location }}
                        </p>
                    </div>

                    <!-- Place Actions -->
                    <div class="mt-5 flex items-center gap-3 border-t border-slate-100 pt-4">

                        <a href="/places/{{ $place->id }}/edit"
                           class="rounded-lg bg-blue-50 px-4 py-2 font-medium text-blue-700 hover:bg-blue-100">
                            Edit
                        </a>

                        <form action="/places/{{ $place->id }}" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this place?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="rounded-lg bg-red-50 px-4 py-2 font-medium text-red-700 hover:bg-red-100">
                                Delete
                            </button>
                        </form>

                    </div>

                </div>

            @empty

                <div class="rounded-2xl bg-white p-8 text-center shadow-sm ring-1 ring-slate-200 md:col-span-2 lg:col-span-3">
                    <h3 class="text-lg font-semibold text-slate-900">
                        No places found
                    </h3>

                    <p class="mt-2 text-slate-500">
                        @if (!empty($search))
                            Try another place name or location.
                        @else
                            No places have been added yet.
                        @endif
                    </p>

                    @if (!empty($search))
                        <a href="/places"
                           class="mt-4 inline-block font-medium text-blue-600 hover:text-blue-800">
                            View all places
                        </a>
                    @endif
                </div>

            @endforelse

        </div>

        <!-- Footer -->
        <footer class="mt-12 border-t border-slate-200 py-6 text-center text-sm text-slate-500">
            &copy; {{ date('Y') }} Ondo Town Explorer. All rights reserved.
        </footer>

    </main>

</body>
</html>
