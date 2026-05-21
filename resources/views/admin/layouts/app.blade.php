<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- Tailwind CSS CDN for quick setup -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans antialiased">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar Navigation -->
        <aside class="w-64 bg-gray-900 text-white flex flex-col">
            <div class="p-5 text-xl font-bold tracking-wider border-b border-gray-800">
                Admin Panel
            </div>
            <nav class="flex-1 p-4 space-y-2">
                <a href="{{ route('admin.categories.index') }}"
                    class="block px-4 py-2.5 rounded transition hover:bg-gray-800 {{ Request::is('admin/categories*') ? 'bg-gray-800 font-semibold' : '' }}">
                    📁 Categories
                </a>
                <a href="{{ route('admin.products.index') }}"
                    class="block px-4 py-2.5 rounded transition hover:bg-gray-800 {{ Request::is('admin/products*') ? 'bg-gray-800 font-semibold' : '' }}">
                    📦 Products
                </a>
                <a href="{{ route('admin.contacts.index') }}"
                    class="block px-4 py-2.5 rounded transition hover:bg-gray-800 {{ Request::is('admin/contacts*') ? 'bg-gray-800 font-semibold' : '' }}">
                    ✉️ Contacts
                </a>
            </nav>
            <div class="p-4 border-t border-gray-800 text-xs text-gray-500 text-center">
                v1.0.0
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-y-auto">
            <!-- Top Header -->
            <header class="bg-white shadow px-6 py-4 flex justify-between items-center">
                <h1 class="text-xl font-semibold text-gray-800">
                    @yield('title', 'Dashboard')
                </h1>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-600 font-medium">{{ auth()->user()->name }}</span>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm text-gray-600 hover:bg-gray-100">
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            <!-- Dynamic Page Content -->
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>

</body>

</html>
