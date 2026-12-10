<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Hardware Inventory</h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">

        @if (session('ok'))
            <div class="p-3 bg-green-100 text-green-800 rounded">
                {{ session('ok') }}
            </div>
        @endif

        {{-- Summary counts --}}
        <div class="grid grid-cols-3 gap-3 text-center">
            @foreach (\App\Models\Item::STATUSES as $key => $label)
                <div class="bg-white shadow rounded p-3">
                    <div class="text-2xl font-bold">
                        {{ $counts[$key] ?? 0 }}
                    </div>
                    <div class="text-xs text-gray-500 uppercase">
                        {{ $label }}
                    </div>
                </div>
            @endforeach
        </div>
        <div class="py-6 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">

    {{-- Back to dashboard --}}
    <div>
        <a href="{{ route('dashboard') }}"
           class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">
            &larr; Back to Dashboard
        </a>
    </div>

    @if (session('ok'))
        <div class="p-3 bg-green-100 text-green-800 rounded">
            {{ session('ok') }}
        </div>
    @endif

    {{-- the rest of your file stays the same --}}
        {{-- Search / filter --}}
        <form method="GET" class="flex flex-wrap gap-2">
            <input
                name="q"
                value="{{ request('q') }}"
                placeholder="Search name, serial, location..."
                class="flex-1 rounded border-gray-300"
            >

            <select
                name="category"
                class="rounded border-gray-300"
                onchange="this.form.submit()"
            >
                <option value="">All categories</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected((string) request('category') === (string) $c->id)>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>

            @can('create', \App\Models\Item::class)
                <a href="{{ route('items.create') }}"
                   class="px-3 py-2 rounded bg-blue-600 text-white">
                    + Add Item
                </a>
            @endcan
        </form>

        {{-- Inventory table --}}
        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 text-xs uppercase">
                        <th class="p-3">Item</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <th>Status</th>
                        <th>Location</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($items as $item)
                        <tr class="border-t">
                            <td class="p-3">
                                <b>{{ $item->name }}</b>
                                <br>
                                <span class="text-gray-500">
                                    {{ $item->serial_number ?? 'No serial number' }}
                                </span>
                            </td>

                            <td>{{ $item->category?->name ?? '—' }}</td>

                            <td class="font-semibold">
                                {{ $item->quantity }}
                            </td>

                            <td>
                                {{ \App\Models\Item::STATUSES[$item->status] ?? $item->status }}
                            </td>

                            <td>{{ $item->location ?? '—' }}</td>

                            <td class="p-3">
                                <div class="flex flex-wrap gap-2">

                                    {{-- Stock In --}}
                                    @can('stockIn', $item)
                                        <form method="POST"
                                              action="{{ route('items.stockIn', $item) }}"
                                              class="flex gap-1">
                                            @csrf
                                            <input
                                                type="number"
                                                name="quantity"
                                                min="1"
                                                required
                                                placeholder="Qty"
                                                class="w-16 rounded border-gray-300 text-xs"
                                            >
                                            <button class="px-2 py-1 border rounded">
                                                Stock In
                                            </button>
                                        </form>
                                    @endcan

                                    {{-- Stock Out --}}
                                    @can('stockOut', $item)
                                        <form method="POST"
                                              action="{{ route('items.stockOut', $item) }}"
                                              class="flex gap-1">
                                            @csrf
                                            <input
                                                type="number"
                                                name="quantity"
                                                min="1"
                                                max="{{ $item->quantity }}"
                                                required
                                                placeholder="Qty"
                                                class="w-16 rounded border-gray-300 text-xs"
                                            >
                                            <button class="px-2 py-1 border rounded"
                                                    @disabled($item->quantity < 1)>
                                                Stock Out
                                            </button>
                                        </form>
                                    @endcan

                                    {{-- Edit --}}
                                    @can('update', $item)
                                        <a href="{{ route('items.edit', $item) }}"
                                           class="px-2 py-1 border rounded">
                                            Edit
                                        </a>
                                    @endcan

                                    {{-- Delete --}}
                                    @can('delete', $item)
                                        <form method="POST"
                                              action="{{ route('items.destroy', $item) }}"
                                              onsubmit="return confirm('Delete this item?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="px-2 py-1 border rounded text-red-600">
                                                Delete
                                            </button>
                                        </form>
                                    @endcan

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-500">
                                No items found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $items->links() }}
    </div>
</x-app-layout>