<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Place | Ondo Town Explorer</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800 min-h-screen">

    <!-- Navigation -->
    <nav class="bg-slate-900 text-white px-6 py-5">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">
                Ondo Town Explorer
            </h1>

            <a href="/places"
               class="text-sm text-slate-300 hover:text-orange-400">
                Back to Places
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-3xl mx-auto px-4 py-12">

        <div class="mb-8">
            <p class="text-orange-600 font-semibold text-sm uppercase tracking-wider">
                Place Management
            </p>

            <h2 class="text-3xl font-bold text-slate-900 mt-2">
                Add a New Place
            </h2>

            <p class="text-slate-600 mt-2">
                Add a place to help visitors discover Ondo Town.
            </p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-6 md:p-8">

            <form action="/places" method="POST" class="space-y-6">
                @csrf

                <!-- Place Name -->
                <div>
                    <label for="name" class="block text-sm font-semibold mb-2">
                        Place Name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter the name of the place"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >

                    @error('name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-semibold mb-2">
                        Description
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        placeholder="Describe this place and why visitors should know about it"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Location -->
                <div>
                    <label for="location" class="block text-sm font-semibold mb-2">
                        Location
                    </label>

                    <input
                        type="text"
                        id="location"
                        name="location"
                        value="{{ old('location') }}"
                        placeholder="Enter the area or address"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >

                    @error('location')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Coordinates -->
                <div class="border-t border-slate-200 pt-6">
                    <h3 class="font-semibold text-slate-900 mb-2">
                        Map Coordinates (Optional)
                    </h3>

                    <p class="text-sm text-slate-500 mb-5">
                        You can leave these fields empty if you don't know the coordinates.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label for="latitude" class="block text-sm font-semibold mb-2">
                                Latitude
                            </label>

                            <input
                                type="number"
                                step="any"
                                id="latitude"
                                name="latitude"
                                value="{{ old('latitude') }}"
                                placeholder="Optional"
                                class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            >

                            @error('latitude')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="longitude" class="block text-sm font-semibold mb-2">
                                Longitude
                            </label>

                            <input
                                type="number"
                                step="any"
                                id="longitude"
                                name="longitude"
                                value="{{ old('longitude') }}"
                                placeholder="Optional"
                                class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            >

                            @error('longitude')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex flex-col sm:flex-row gap-3 pt-4">

                    <button
                        type="submit"
                        class="bg-slate-800 hover:bg-slate-700 text-white font-semibold px-6 py-3 rounded-lg transition"
                    >
                        Save Place
                    </button>

                    <a
                        href="/places"
                        class="text-center border border-slate-300 hover:bg-slate-100 font-semibold px-6 py-3 rounded-lg transition"
                    >
                        Cancel
                    </a>

                </div>

            </form>
        </div>

        <p class="text-center text-sm text-slate-500 mt-6">
            &copy; {{ date('Y') }} Ondo Town Explorer
        </p>

    </main>

</body>
</html>

