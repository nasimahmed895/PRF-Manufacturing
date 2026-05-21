@extends('admin.layouts.app')

@section('title', 'Category Management')

@section('content')

    <div class="mx-auto max-w-5xl">

        {{-- Header --}}
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold">
                    Category Management
                </h1>

                <p class="mt-2 text-gray-600">
                    Create, edit, update and delete categories.
                </p>
            </div>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error Message --}}
        @if (session('error'))
            <div class="mb-4 rounded-lg bg-red-100 px-4 py-3 text-red-700">
                {{ session('error') }}
            </div>
        @endif


        {{-- Create Category --}}
        <div class="mb-8 rounded-2xl border bg-white p-6 shadow-sm">

            <h2 class="mb-4 text-xl font-semibold">
                Create Category
            </h2>

            <form action="{{ route('admin.categories.store') }}" method="POST"
                class="flex flex-col gap-4 md:flex-row">

                @csrf

                <div class="flex-1">
                    <input type="text" name="name" placeholder="Category name" value="{{ old('name') }}"
                        class="w-full rounded-lg border px-4 py-3 focus:border-blue-500 focus:outline-none">

                    @error('name')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <button type="submit"
                    class="rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700">
                    Create
                </button>
            </form>
        </div>


        {{-- Category Table --}}
        <div class="overflow-hidden rounded-2xl border bg-white shadow-sm">

            <table class="w-full border-collapse">

                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left">
                            ID
                        </th>

                        <th class="px-6 py-4 text-left">
                            Name
                        </th>

                        <th class="px-6 py-4 text-left">
                            Slug
                        </th>

                        <th class="px-6 py-4 text-center">
                            Products
                        </th>

                        <th class="px-6 py-4 text-center">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($categories as $category)
                        <tr class="border-t">

                            <td class="px-6 py-4">
                                {{ $category->id }}
                            </td>

                            <td class="px-6 py-4 font-medium">
                                {{ $category->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-500">
                                {{ $category->slug }}
                            </td>

                            <td class="px-6 py-4 text-center">
                                {{ $category->products_count }}
                            </td>

                            <td class="px-6 py-4">

                                <div class="flex items-center justify-center gap-2">

                                    {{-- Edit Button --}}
                                    <button
                                        onclick="openEditModal(
                                        '{{ $category->id }}',
                                        '{{ addslashes($category->name) }}'
                                    )"
                                        class="rounded-lg bg-yellow-500 px-4 py-2 text-sm font-medium text-white hover:bg-yellow-600">

                                        Edit
                                    </button>


                                    {{-- Delete Form --}}
                                    <form action="{{ route('admin.categories.destroy', $category) }}"
                                        method="POST" onsubmit="return confirm('Delete this category?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">

                                            Delete
                                        </button>
                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">

                                No categories found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- Edit Modal --}}
    <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">

        <div class="w-full max-w-md rounded-2xl bg-white p-6">

            <div class="mb-4 flex items-center justify-between">

                <h2 class="text-xl font-bold">
                    Edit Category
                </h2>

                <button onclick="closeEditModal()" class="text-2xl text-gray-500 hover:text-black">
                    &times;
                </button>
            </div>

            <form id="editForm" method="POST">

                @csrf
                @method('PUT')

                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Category Name
                    </label>

                    <input type="text" name="name" id="editName"
                        class="w-full rounded-lg border px-4 py-3 focus:border-blue-500 focus:outline-none">
                </div>

                <div class="mt-6 flex justify-end gap-3">

                    <button type="button" onclick="closeEditModal()"
                        class="rounded-lg border px-5 py-2 hover:bg-gray-100">

                        Cancel
                    </button>

                    <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">

                        Update
                    </button>

                </div>

            </form>

        </div>

    </div>


    <script>
        function openEditModal(id, name) {
            const modal = document.getElementById('editModal');

            modal.classList.remove('hidden');
            modal.classList.add('flex');

            document.getElementById('editName').value = name;

            document.getElementById('editForm').action =
                `/admin/categories/${id}`;
        }

        function closeEditModal() {
            const modal = document.getElementById('editModal');

            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>

@endsection
