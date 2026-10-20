<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Place | Ondo Town Explorer</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 font-sans text-slate-800">

    <!-- Navigation Bar -->
    <nav class="bg-slate-900 px-6 py-5 text-white shadow-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between">
            <h2 class="text-xl font-bold md:text-2xl">
                Ondo Town Explorer
            </h2>

            <a href="/"
               class="rounded-lg px-4 py-2 transition hover:bg-slate-800">
                Home
            </a>
        </div>
    </nav>

    <!-- Main Section -->
    <main class="mx-auto max-w-3xl px-5 py-12">

        <div class="mb-8">
            <p class="mb-2 text-sm font-semibold uppercase tracking-wider text-blue-900">
                Explore and Discover
            </p>

            <h1 class="text-3xl font-bold tracking-tight text-slate-950 md:text-4xl">
                Edit Place
            </h1>

            <p class="mt-3 leading-7 text-slate-600">
                Update the information and coordinates of this place in Ondo Town.
            </p>
        </div>

        <!-- Form Card -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-lg sm:p-9">

            <form action="/places/{{ $place->id }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Place Name -->
                <div class="mb-6">
                    <label for="name"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Place Name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $place->name) }}"
                        placeholder="Enter the name of the place"
                        required
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <label for="description"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Description
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        placeholder="Describe this place and what makes it special..."
                        required
                        class="w-full resize-y rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-100"
                    >{{ old('description', $place->description) }}</textarea>

                    @error('description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Location -->
                <div class="mb-6">
                    <label for="location"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Location
                    </label>

                    <input
                        type="text"
                        id="location"
                        name="location"
                        value="{{ old('location', $place->location) }}"
                        placeholder="Enter the area or address"
                        required
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('location')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Latitude -->
                <div class="mb-6">
                    <label for="latitude"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Latitude
                    </label>

                    <input
                        type="number"
                        step="any"
                        id="latitude"
                        name="latitude"
                        value="{{ old('latitude', $place->latitude) }}"
                        placeholder="Enter latitude"
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('latitude')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-2 text-xs text-slate-500">
                        Latitude identifies the north–south position of the place.
                    </p>
                </div>

                <!-- Longitude -->
                <div class="mb-8">
                    <label for="longitude"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Longitude
                    </label>

                    <input
                        type="number"
                        step="any"
                        id="longitude"
                        name="longitude"
                        value="{{ old('longitude', $place->longitude) }}"
                        placeholder="Enter longitude"
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-900 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('longitude')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-2 text-xs text-slate-500">
                        Longitude identifies the east–west position of the place.
                    </p>
                </div>

                <!-- Buttons -->
                <div class="flex flex-col gap-3 border-t border-slate-100 pt-6 sm:flex-row">

                    <button
                        type="submit"
                        class="rounded-lg bg-blue-950 px-6 py-3 font-semibold text-white shadow-sm transition hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-900 focus:ring-offset-2"
                    >
                        Update Place
                    </button>

                    <a
                        href="/places"
                        class="rounded-lg border border-slate-300 px-6 py-3 text-center font-semibold text-slate-700 transition hover:bg-slate-100"
                    >
                        Back to Places
                    </a>

                </div>

            </form>
        </div>

        <!-- Footer Text -->
        <p class="mt-8 text-center text-sm text-slate-500">
            Discover the beauty, culture, and attractions of Ondo.
        </p>

    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-200 bg-white py-6 text-center text-sm text-slate-500">
        &copy; {{ date('Y') }} Ondo Town Explorer. All rights reserved.
    </footer>

</body>
</html>