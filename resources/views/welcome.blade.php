<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ondo Town Explorer</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800">

    <nav class="bg-slate-900 text-white px-8 py-5 flex justify-between items-center">
        <h1 class="text-xl font-bold">Ondo Town Explorer</h1>

        <div class="space-x-6">
            <a href="/" class="hover:text-orange-400">Home</a>
            <a href="/places" class="hover:text-orange-400">Explore Places</a>
            <a href="/admin/login" class="hover:text-orange-400">Admin Login</a>
        </div>
    </nav>

    <section class="bg-slate-900 text-white text-center px-6 py-24">
        <h2 class="text-4xl md:text-5xl font-bold mb-6">
            Discover the Beauty of Ondo Town
        </h2>

        <p class="text-lg text-slate-300 max-w-2xl mx-auto mb-8">
            Explore interesting places, discover local attractions,
            and learn more about the culture and beauty of Ondo Town.
        </p>

        <a href="/places"
           class="inline-block bg-orange-500 hover:bg-orange-600 text-white font-semibold px-8 py-3 rounded-lg">
            Explore Places
        </a>
    </section>

    <section class="px-8 py-16 text-center">
        <h2 class="text-3xl font-bold mb-4">Explore Ondo Town</h2>

        <p class="text-slate-600 max-w-xl mx-auto mb-8">
            Find places around Ondo Town and learn about their locations
            and importance to the community.
        </p>

        <a href="/places"
           class="inline-block border border-slate-300 hover:bg-slate-100 px-6 py-3 rounded-lg">
            View All Places
        </a>
    </section>

    <footer class="bg-slate-900 text-slate-300 text-center py-6">
        <p>&copy; {{ date('Y') }} Ondo Town Explorer. All rights reserved.</p>
    </footer>

</body>
</html>

