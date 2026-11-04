<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | Ondo Town Explorer</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-7 sm:p-9">

        <div class="mb-7">
            <h1 class="text-2xl font-bold text-slate-900">
                Forgot Password?
            </h1>

            <p class="text-slate-500 text-sm mt-2">
                Enter your admin email address and we'll send you a password reset link.
            </p>
        </div>

        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm mb-5">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm mb-5">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                    Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your admin email"
                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
                    required
                    autocomplete="email"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-slate-900 hover:bg-slate-700 text-white font-bold py-3 rounded-lg transition"
            >
                Send Reset Link
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="{{ url('/admin/login') }}"
               class="text-sm text-orange-600 hover:text-orange-700 font-semibold">
                &larr; Back to Admin Login
            </a>
        </div>

    </div>

</body>
</html>
