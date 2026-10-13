<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Place | Ondo Town Explorer</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 px-4 py-10">

    <div class="mx-auto max-w-2xl">

        <!-- Header -->
        <div class="mb-8 text-center">
            <h1 class="mb-2 text-3xl font-bold text-slate-900">
                Edit Place
            </h1>

            <p class="text-slate-600">
                Update information about this location in Ondo Town.
            </p>
        </div>

        <!-- Form Card -->
        <div class="rounded-2xl bg-white p-6 shadow-lg sm:p-10">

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
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-green-600 focus:ring-2 focus:ring-green-100"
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
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-green-600 focus:ring-2 focus:ring-green-100"
                    >{{ old('description', $place->description) }}</textarea>

                    @error('description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Location -->
                <div class="mb-8">
                    <label for="location"
                        class="mb-2 block text-sm font-semibold text-slate-700">
                        Location
                    </label>

                    <input
                        type="text"
                        id="location"
                        name="location"
                        value="{{ old('location', $place->location) }}"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-green-600 focus:ring-2 focus:ring-green-100"
                    >

                    @error('location')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex flex-col gap-3 sm:flex-row">

                    <button
                        type="submit"
                        class="flex-1 rounded-lg bg-slate-900 px-6 py-3 font-semibold text-white transition hover:bg-slate-700"
                    >
                        Update Place
                    </button>

                    <a
                        href="/places"
                        class="rounded-lg bg-slate-200 px-6 py-3 text-center font-semibold text-slate-700 transition hover:bg-slate-300"
                    >
                        Back to Places
                    </a>

                </div>

            </form>

        </div>

        <p class="mt-6 text-center text-sm text-slate-500">
            Ondo Town Explorer — Discover the beauty of Ondo.
        </p>

    </div>

</body>
</html>
