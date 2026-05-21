@extends('admin.layouts.app')

@section('title', 'Contact Messages')

@section('content')

    <div class="mx-auto max-w-7xl">

        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold">Contact Messages</h1>
            <p class="mt-2 text-gray-600">All messages submitted via the contact form.</p>
        </div>

        {{-- Success --}}
        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- Table --}}
        <div class="overflow-hidden rounded-2xl border bg-white shadow-sm">

            <table class="w-full border-collapse text-sm">

                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-5 py-4 text-left font-semibold">#</th>
                        <th class="px-5 py-4 text-left font-semibold">Name</th>
                        <th class="px-5 py-4 text-left font-semibold">Company</th>
                        <th class="px-5 py-4 text-left font-semibold">Email / Phone</th>
                        <th class="px-5 py-4 text-left font-semibold">Topic</th>
                        <th class="px-5 py-4 text-left font-semibold">Message</th>
                        <th class="px-5 py-4 text-left font-semibold">Date</th>
                        <th class="px-5 py-4 text-center font-semibold">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($contacts as $contact)
                        <tr class="border-t align-top hover:bg-gray-50">

                            <td class="px-5 py-4 text-gray-400">{{ $contact->id }}</td>

                            <td class="px-5 py-4 font-medium text-gray-800">
                                {{ $contact->name }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $contact->company ?? '—' }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                @if ($contact->email)
                                    <div>{{ $contact->email }}</div>
                                @endif
                                <div class="text-gray-800 font-medium">{{ $contact->phone }}</div>
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $contact->topic ?? '—' }}
                            </td>

                            <td class="px-5 py-4 text-gray-600 max-w-xs">
                                <div class="line-clamp-3">{{ $contact->message }}</div>
                                @if (strlen($contact->message) > 120)
                                    <button
                                        onclick="openModal('{{ $contact->id }}')"
                                        class="mt-1 text-xs text-blue-600 hover:underline">
                                        Read more
                                    </button>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-gray-500 whitespace-nowrap">
                                {{ $contact->created_at->format('d M Y') }}<br>
                                <span class="text-xs text-gray-400">{{ $contact->created_at->format('H:i') }}</span>
                            </td>

                            <td class="px-5 py-4 text-center">
                                <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST"
                                    onsubmit="return confirm('Delete this message?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700">
                                        Delete
                                    </button>
                                </form>
                            </td>

                        </tr>

                        {{-- Full message modal --}}
                        <div id="modal-{{ $contact->id }}"
                            class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
                            <div class="w-full max-w-lg rounded-2xl bg-white p-6">
                                <div class="mb-4 flex items-start justify-between">
                                    <div>
                                        <h3 class="text-lg font-bold">{{ $contact->name }}</h3>
                                        @if ($contact->company)
                                            <p class="text-sm text-gray-500">{{ $contact->company }}</p>
                                        @endif
                                    </div>
                                    <button onclick="closeModal('{{ $contact->id }}')"
                                        class="text-2xl text-gray-400 hover:text-black">&times;</button>
                                </div>
                                <div class="mb-3 flex gap-4 text-sm text-gray-600">
                                    @if ($contact->email)
                                        <span>{{ $contact->email }}</span>
                                    @endif
                                    <span class="font-medium text-gray-800">{{ $contact->phone }}</span>
                                    @if ($contact->topic)
                                        <span class="rounded bg-blue-50 px-2 py-0.5 text-blue-700">{{ $contact->topic }}</span>
                                    @endif
                                </div>
                                <p class="whitespace-pre-wrap text-sm text-gray-700 leading-relaxed">{{ $contact->message }}</p>
                                <p class="mt-4 text-xs text-gray-400">{{ $contact->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>

                    @empty

                        <tr>
                            <td colspan="8" class="px-6 py-14 text-center text-gray-400">
                                No contact messages yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <script>
        function openModal(id) {
            const el = document.getElementById('modal-' + id);
            el.classList.remove('hidden');
            el.classList.add('flex');
        }

        function closeModal(id) {
            const el = document.getElementById('modal-' + id);
            el.classList.add('hidden');
            el.classList.remove('flex');
        }
    </script>

@endsection
