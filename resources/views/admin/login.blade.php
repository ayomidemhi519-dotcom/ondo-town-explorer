
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Ondo Town Explorer</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-md">

        <!-- Website Logo and Heading -->
        <div class="text-center mb-8">

            <h1 class="text-3xl font-bold text-white">
                Ondo Town Explorer
            </h1>

            <p class="text-slate-400 mt-2">
                Super Admin Portal
            </p>

        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-2xl shadow-2xl p-7 sm:p-9">

            <div class="mb-7">
                <h2 class="text-2xl font-bold text-slate-900">
                    Welcome Back!
                </h2>

                <p class="text-slate-500 text-sm mt-2">
                    Sign in to manage places in Ondo Town.
                </p>
            </div>

            <!-- Error Message -->
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm mb-5">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Success Message -->
            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm mb-5">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Login Form -->
            <form action="/admin/login" method="POST" class="space-y-5">

                @csrf

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email address"
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                        required
                        autocomplete="username"
                    >
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                        required
                        autocomplete="current-password"
                    >
                </div>

                <!-- Forgot Password Link -->
                <div class="text-right">
                    <a
                        href="{{ route('password.request') }}"
                        class="text-sm font-semibold text-orange-600 hover:text-orange-700"
                    >
                        Forgot Password?
                    </a>
                </div>

                <!-- Login Button -->
                <button
                    type="submit"
                    class="w-full bg-slate-900 hover:bg-slate-700 text-white font-bold py-3 rounded-lg transition duration-200 shadow-md"
                >
                    Sign In to Dashboard
                </button>

            </form>

            <!-- Back to Website -->
            <div class="text-center mt-6">
                <a href="/" class="text-sm text-slate-500 hover:text-slate-700 transition">
                    &larr; Back to Ondo Town Explorer
                </a>
            </div>

        </div>

        <!-- Footer -->
        <p class="text-center text-slate-500 text-sm mt-7">
            &copy; {{ date('Y') }} Ondo Town Explorer. All rights reserved.
        </p>

    </div>

</body>
</html>
