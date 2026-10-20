<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ondo Town Explorer | Discover Ondo</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 font-sans text-slate-800">

    <!-- Navigation -->
    <nav class="bg-slate-900 px-6 py-5 text-white shadow-lg">
        <div class="mx-auto flex max-w-7xl items-center justify-between">

            <a href="/" class="text-xl font-bold md:text-2xl">
                <span class="text-orange-500"></span>
                Ondo Town Explorer
            </a>

            <div class="flex items-center gap-5 md:gap-8">
                <a href="/" class="font-medium text-orange-400">
                    Home
                </a>

                <a href="/places"
                   class="font-medium transition hover:text-orange-400">
                    Explore Places
                </a>
            </div>

        </div>
    </nav>

    <!-- Hero Section -->
    <section
        class="relative overflow-hidden min-h-screen bg-slate-900 bg-cover bg-center px-6 py-28 text-white md:py-40"
        style="background-image: linear-gradient(to right, rgba(15, 23, 42, 0.92), rgba(15, 23, 42, 0.35)), url('https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=2000&q=85');"
    >
        <div class="mx-auto max-w-7xl">

            <p class="mb-4 font-semibold uppercase tracking-widest text-orange-400">
                Welcome to Ondo Town
            </p>

            <h1 class="max-w-3xl text-4xl font-extrabold leading-tight md:text-6xl">
                Discover the Beauty of Ondo Town
            </h1>

            <p class="mt-6 max-w-2xl text-base leading-8 text-slate-200 md:text-lg">
                Explore interesting places, discover local attractions,
                and learn more about the rich culture, history, and beauty
                of Ondo Town.
            </p>

            <a href="/places"
               class="mt-8 inline-block rounded-lg bg-orange-500 px-8 py-4 font-bold text-white shadow-lg transition hover:bg-orange-600">
                Explore Places &rarr;
            </a>

        </div>
    </section>

    <!-- Introduction Section -->
    <section class="px-6 py-20">
        <div class="mx-auto max-w-7xl text-center">

            <p class="mb-3 font-semibold uppercase tracking-widest text-blue-900">
                Why Explore Ondo Town?
            </p>

            <h2 class="text-3xl font-bold text-slate-900 md:text-4xl">
                More Than Just a Destination
            </h2>

            <p class="mx-auto mt-5 max-w-2xl leading-8 text-slate-600">
                Ondo Town is a place full of history, culture, natural beauty,
                and welcoming communities. Discover the places and experiences
                that make it special.
            </p>

            <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">

                <!-- Feature 1 -->
                <div class="rounded-2xl bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="mb-4 text-4xl">🏞️</div>

                    <h3 class="mb-3 text-xl font-bold text-slate-900">
                        Beautiful Places
                    </h3>

                    <p class="leading-7 text-slate-600">
                        Discover landmarks, attractions, and interesting
                        locations around Ondo Town.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="rounded-2xl bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="mb-4 text-4xl">🎭</div>

                    <h3 class="mb-3 text-xl font-bold text-slate-900">
                        Rich Culture
                    </h3>

                    <p class="leading-7 text-slate-600">
                        Learn about local traditions, cultural heritage,
                        and community life.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="rounded-2xl bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="mb-4 text-4xl">📍</div>

                    <h3 class="mb-3 text-xl font-bold text-slate-900">
                        Find Locations
                    </h3>

                    <p class="leading-7 text-slate-600">
                        Explore places and view their location information
                        to help plan your visit.
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="rounded-2xl bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="mb-4 text-4xl">🤝</div>

                    <h3 class="mb-3 text-xl font-bold text-slate-900">
                        Local Community
                    </h3>

                    <p class="leading-7 text-slate-600">
                        Learn more about the community and the places
                        that make Ondo special.
                    </p>
                </div>

            </div>

        </div>
    </section>

    <!-- Featured Places Section -->
    <section class="bg-slate-100 px-6 py-20">
        <div class="mx-auto max-w-7xl">

            <div class="mb-12 text-center">
                <p class="mb-3 font-semibold uppercase tracking-widest text-blue-900">
                    Start Exploring
                </p>

                <h2 class="text-3xl font-bold text-slate-900 md:text-4xl">
                    Discover Places Around Ondo
                </h2>

                <p class="mx-auto mt-4 max-w-2xl leading-7 text-slate-600">
                    Find useful information about places, their descriptions,
                    and where they are located.
                </p>
            </div>

            <div class="grid gap-6 md:grid-cols-3">

                <!-- Place Card 1 -->
                <div class="rounded-2xl bg-white p-7 shadow-sm transition hover:shadow-lg">
                    <div class="mb-4 text-4xl">🏛️</div>

                    <h3 class="mb-3 text-xl font-bold text-slate-900">
                        Historical Places
                    </h3>

                    <p class="mb-5 leading-7 text-slate-600">
                        Learn about places connected to the history
                        and heritage of the community.
                    </p>

                    <a href="/places"
                       class="font-semibold text-blue-900 hover:text-orange-600">
                        Explore places &rarr;
                    </a>
                </div>

                <!-- Place Card 2 -->
                <div class="rounded-2xl bg-white p-7 shadow-sm transition hover:shadow-lg">
                    <div class="mb-4 text-4xl">🌳</div>

                    <h3 class="mb-3 text-xl font-bold text-slate-900">
                        Natural Attractions
                    </h3>

                    <p class="mb-5 leading-7 text-slate-600">
                        Discover outdoor locations and natural attractions
                        around the town.
                    </p>

                    <a href="/places"
                       class="font-semibold text-blue-900 hover:text-orange-600">
                        Explore places &rarr;
                    </a>
                </div>

                <!-- Place Card 3 -->
                <div class="rounded-2xl bg-white p-7 shadow-sm transition hover:shadow-lg">
                    <div class="mb-4 text-4xl">🏘️</div>

                    <h3 class="mb-3 text-xl font-bold text-slate-900">
                        Community Locations
                    </h3>

                    <p class="mb-5 leading-7 text-slate-600">
                        Find locations and learn more about their importance
                        to people living in Ondo Town.
                    </p>

                    <a href="/places"
                       class="font-semibold text-blue-900 hover:text-orange-600">
                        Explore places &rarr;
                    </a>
                </div>

            </div>

            <div class="mt-12 text-center">
                <a href="/places"
                   class="inline-block rounded-lg border-2 border-blue-950 px-8 py-3 font-bold text-blue-950 transition hover:bg-blue-950 hover:text-white">
                    View All Places &rarr;
                </a>
            </div>

        </div>
    </section>

    <!-- Call to Action -->
    <section class="bg-blue-950 px-6 py-16 text-center text-white">
        <div class="mx-auto max-w-3xl">

            <h2 class="text-3xl font-bold md:text-4xl">
                Ready to Explore Ondo Town?
            </h2>

            <p class="mt-4 leading-7 text-slate-300">
                Start discovering places and learning more about the town.
            </p>

            <a href="/places"
               class="mt-7 inline-block rounded-lg bg-orange-500 px-8 py-3 font-bold text-white transition hover:bg-orange-600">
                Explore Now
            </a>

        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 px-6 py-8 text-center text-slate-300">
        <h3 class="mb-2 text-lg font-bold text-white">
            Ondo Town Explorer
        </h3>

        <p class="text-sm">
            Discover the beauty, culture, and attractions of Ondo.
        </p>

        <p class="mt-5 text-sm text-slate-400">
            &copy; {{ date('Y') }} Ondo Town Explorer. All rights reserved.
        </p>
    </footer>

</body>
</html>
