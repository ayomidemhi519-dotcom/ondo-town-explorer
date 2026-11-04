
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Ondo Town Explorer</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-7 sm:p-9">

        <div class="mb-7">
            <h1 class="text-2xl font-bold text-slate-900">
                Reset Your Password
            </h1>

            <p class="text-slate-500 text-sm mt-2">
                Enter your email address and choose a new password.
            </p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm mb-5">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                    Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $email) }}"
                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
                    required
                    autocomplete="email"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                    New Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter a new password"
                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
                    required
                    minlength="8"
                    autocomplete="new-password"
                >
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-2">
                    Confirm New Password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Enter the new password again"
                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
                    required
                    minlength="8"
                    autocomplete="new-password"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-slate-900 hover:bg-slate-700 text-white font-bold py-3 rounded-lg transition"
            >
                Reset Password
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
