@extends('admin.layouts.app')

@section('title', 'Product Management')

@section('content')

    <div class="mx-auto max-w-7xl">

        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold">
                Product Management
            </h1>

            <p class="mt-2 text-gray-600">
                Create, edit, update and delete products.
            </p>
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


        {{-- Create Product --}}
        <div class="mb-10 rounded-2xl border bg-white p-6 shadow-sm">

            <h2 class="mb-6 text-xl font-semibold">
                Create Product
            </h2>

            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data"
                class="grid gap-6 md:grid-cols-2">

                @csrf

                {{-- Category --}}
                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Category
                    </label>

                    <select name="category_id" class="w-full rounded-lg border px-4 py-3">

                        <option value="">
                            Select Category
                        </option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('category_id')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                {{-- Product Name --}}
                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Product Name
                    </label>

                    <input type="text" name="name" value="{{ old('name') }}"
                        class="w-full rounded-lg border px-4 py-3">

                    @error('name')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                {{-- Image --}}
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium">
                        Product Image
                    </label>

                    <input type="file" name="image" class="w-full rounded-lg border px-4 py-3">

                    @error('image')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                {{-- Description --}}
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium">
                        Description
                    </label>

                    <textarea name="description" rows="4" class="w-full rounded-lg border px-4 py-3">{{ old('description') }}</textarea>

                    @error('description')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                {{-- Submit --}}
                <div class="md:col-span-2">
                    <button type="submit"
                        class="rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700">

                        Create Product
                    </button>
                </div>

            </form>

        </div>


        {{-- Product Table --}}
        <div class="overflow-hidden rounded-2xl border bg-white shadow-sm">

            <table class="w-full border-collapse">

                <thead class="bg-gray-100">

                    <tr>

                        <th class="px-4 py-4 text-left">
                            Image
                        </th>

                        <th class="px-4 py-4 text-left">
                            Product
                        </th>

                        <th class="px-4 py-4 text-left">
                            Category
                        </th>

                        <th class="px-4 py-4 text-left">
                            Description
                        </th>

                        <th class="px-4 py-4 text-center">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($products as $product)
                        <tr class="border-t">

                            {{-- Image --}}
                            <td class="px-4 py-4">

                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}" class="h-16 w-16 rounded-lg object-cover">
                                @else
                                    <div
                                        class="flex h-16 w-16 items-center justify-center rounded-lg bg-gray-100 text-xs text-gray-400">
                                        No Image
                                    </div>
                                @endif

                            </td>


                            {{-- Product --}}
                            <td class="px-4 py-4">

                                <h3 class="font-semibold">
                                    {{ $product->name }}
                                </h3>

                                <p class="text-sm text-gray-500">
                                    {{ $product->slug }}
                                </p>

                            </td>


                            {{-- Category --}}
                            <td class="px-4 py-4">
                                {{ $product->category->name ?? 'N/A' }}
                            </td>


                            {{-- Description --}}
                            <td class="px-4 py-4 text-sm text-gray-600">
                                {{ Str::limit($product->description, 80) }}
                            </td>


                            {{-- Actions --}}
                            <td class="px-4 py-4">

                                <div class="flex items-center justify-center gap-2">

                                    {{-- Edit --}}
                                    <button
                                        onclick="openEditModal(
                                        '{{ $product->id }}',
                                        '{{ $product->category_id }}',
                                        '{{ addslashes($product->name) }}',
                                        '{{ addslashes($product->description) }}'
                                    )"
                                        class="rounded-lg bg-yellow-500 px-4 py-2 text-sm text-white hover:bg-yellow-600">

                                        Edit
                                    </button>


                                    {{-- Delete --}}
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                        onsubmit="return confirm('Delete this product?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="rounded-lg bg-red-600 px-4 py-2 text-sm text-white hover:bg-red-700">

                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">

                                No products found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>



    {{-- Edit Modal --}}
    <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">

        <div class="w-full max-w-2xl rounded-2xl bg-white p-6">

            <div class="mb-6 flex items-center justify-between">

                <h2 class="text-2xl font-bold">
                    Edit Product
                </h2>

                <button onclick="closeEditModal()" class="text-3xl text-gray-500 hover:text-black">
                    &times;
                </button>

            </div>


            <form id="editForm" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="grid gap-6 md:grid-cols-2">

                    {{-- Category --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium">
                            Category
                        </label>

                        <select name="category_id" id="editCategory" class="w-full rounded-lg border px-4 py-3">

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>


                    {{-- Name --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium">
                            Product Name
                        </label>

                        <input type="text" name="name" id="editName" class="w-full rounded-lg border px-4 py-3">
                    </div>


                    {{-- Image --}}
                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium">
                            Replace Image
                        </label>

                        <input type="file" name="image" class="w-full rounded-lg border px-4 py-3">
                    </div>


                    {{-- Description --}}
                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium">
                            Description
                        </label>

                        <textarea name="description" id="editDescription" rows="4" class="w-full rounded-lg border px-4 py-3"></textarea>
                    </div>

                </div>


                <div class="mt-6 flex justify-end gap-3">

                    <button type="button" onclick="closeEditModal()"
                        class="rounded-lg border px-5 py-2 hover:bg-gray-100">

                        Cancel
                    </button>

                    <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">

                        Update Product
                    </button>

                </div>

            </form>

        </div>

    </div>


    <script>
        function openEditModal(id, categoryId, name, description) {
            const modal = document.getElementById('editModal');

            modal.classList.remove('hidden');
            modal.classList.add('flex');

            document.getElementById('editCategory').value = categoryId;

            document.getElementById('editName').value = name;

            document.getElementById('editDescription').value = description;

            document.getElementById('editForm').action =
                `/admin/products/${id}`;
        }


        function closeEditModal() {
            const modal = document.getElementById('editModal');

            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>

@endsection
