<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gray-100 flex items-center justify-center font-sans antialiased">

    <div class="w-full max-w-md">

        {{-- Logo / Title --}}
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-gray-900">Admin Panel</h1>
            <p class="mt-1 text-sm text-gray-500">PRF Manufacturing</p>
        </div>

        {{-- Card --}}
        <div class="rounded-2xl bg-white shadow-sm border p-8">

            <h2 class="mb-6 text-xl font-semibold text-gray-800">Sign in to your account</h2>

            {{-- Error --}}
            @if ($errors->any())
                <div class="mb-5 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login') }}" method="POST" class="space-y-5">

                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="block mb-1.5 text-sm font-medium text-gray-700">
                        Email address
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        autofocus
                        required
                        class="w-full rounded-lg border px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 @error('email') border-red-400 @enderror"
                        placeholder="admin@example.com"
                    >
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block mb-1.5 text-sm font-medium text-gray-700">
                        Password
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="w-full rounded-lg border px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                        placeholder="••••••••"
                    >
                </div>

                {{-- Remember --}}
                <div class="flex items-center gap-2">
                    <input type="checkbox" id="remember" name="remember" class="rounded border-gray-300">
                    <label for="remember" class="text-sm text-gray-600">Remember me</label>
                </div>

                {{-- Submit --}}
                <button
                    type="submit"
                    class="w-full rounded-lg bg-blue-600 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition"
                >
                    Sign In
                </button>

            </form>

        </div>

    </div>

</body>

</html>
