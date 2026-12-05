<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Hardware Inventory</h2></x-slot>

    <div class="py-6 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @if (session('ok'))<div class="p-3 bg-green-100 text-green-800 rounded">{{ session('ok') }}</div>@endif

        {{-- Summary counts --}}
        <div class="grid grid-cols-3 gap-3 text-center">
            @foreach (\App\Models\Item::STATUSES as $key => $label)
                <div class="bg-white shadow rounded p-3">
                    <div class="text-2xl font-bold">{{ $counts[$key] ?? 0 }}</div>
                    <div class="text-xs text-gray-500 uppercase">{{ $label }}</div>
                </div>
            @endforeach
        </div>

        {{-- Search / filter --}}
        <form method="GET" class="flex flex-wrap gap-2">
            <input name="q" value="{{ request('q') }}" placeholder="Search name, serial, location…" class="flex-1 rounded border-gray-300">
            <select name="category" class="rounded border-gray-300" onchange="this.form.submit()">
                <option value="">All categories</option>
                @foreach ($categories as $c)
                    <option value="{{ $c }}" @selected(request('category') === $c)>{{ $c }}</option>
                @endforeach
            </select>
            @can('create', \App\Models\Item::class)
                <a href="{{ route('items.create') }}" class="px-3 py-2 rounded bg-blue-600 text-white">+ Add item</a>
            @endcan
        </form>

        {{-- Table --}}
        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm">
                <tr class="text-left text-gray-500 text-xs uppercase">
                    <th class="p-3">Item</th><th>Category</th><th>Status</th><th>Held by</th><th>Location</th><th></th>
                </tr>
                @forelse ($items as $item)
                    <tr class="border-t">
                        <td class="p-3"><b>{{ $item->name }}</b><br><span class="text-gray-500">{{ $item->serial_number }}</span></td>
                        <td>{{ $item->category }}</td>
                        <td>{{ \App\Models\Item::STATUSES[$item->status] }}</td>
                        <td>{{ $item->holder?->name ?? '—' }}</td>
                        <td>{{ $item->location }}</td>
                        <td class="p-3 flex gap-2">
                            {{-- Staff can do these two --}}
                            @can('checkout', $item)
                                <form method="POST" action="{{ route('items.checkout', $item) }}">@csrf
                                    <button class="px-2 py-1 border rounded">Check out</button>
                                </form>
                            @endcan
                            @can('return', $item)
                                <form method="POST" action="{{ route('items.return', $item) }}">@csrf
                                    <button class="px-2 py-1 border rounded">Return</button>
                                </form>
                            @endcan

                            {{-- Admin + super admin --}}
                            @can('update', $item)
                                <a href="{{ route('items.edit', $item) }}" class="px-2 py-1 border rounded">Edit</a>
                            @endcan

                            {{-- Super admin only --}}
                            @can('delete', $item)
                                <form method="POST" action="{{ route('items.destroy', $item) }}" onsubmit="return confirm('Delete this item?')">
                                    @csrf @method('DELETE')
                                    <button class="px-2 py-1 border rounded text-red-600">Delete</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-6 text-center text-gray-500">No items found.</td></tr>
                @endforelse
            </table>
        </div>
        {{ $items->links() }}
    </div>
</x-app-layout>