<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Category Management
        </h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">

        @if (session('ok'))
            <div class="p-3 bg-green-100 text-green-800 rounded">
                {{ session('ok') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-3 bg-red-100 text-red-800 rounded">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @can('create', \App\Models\Category::class)
            <div class="bg-white shadow rounded p-5">
                <h3 class="font-semibold mb-3">Add New Category</h3>

                <form method="POST" action="{{ route('categories.store') }}"
                      class="flex flex-wrap gap-2">
                    @csrf

                    <input
                        type="text"
                        name="name"
                        placeholder="Enter category name"
                        maxlength="100"
                        required
                        class="flex-1 rounded border-gray-300"
                    >

                    <button class="px-4 py-2 bg-blue-600 text-white rounded">
                        Add Category
                    </button>
                </form>
            </div>
        @endcan

        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 uppercase text-xs">
                        <th class="p-3">Category Name</th>
                        <th>Items</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($categories as $category)
                        <tr class="border-t">
                            <td class="p-3 font-semibold">
                                {{ $category->name }}
                            </td>

                            <td>{{ $category->items_count }}</td>

                            <td class="p-3">
                                <div class="flex flex-wrap gap-2">

                                    @can('update', $category)
                                        <form method="POST"
                                              action="{{ route('categories.update', $category) }}"
                                              class="flex gap-1">
                                            @csrf
                                            @method('PATCH')

                                            <input
                                                type="text"
                                                name="name"
                                                value="{{ $category->name }}"
                                                required
                                                maxlength="100"
                                                class="w-36 rounded border-gray-300"
                                            >

                                            <button class="px-2 py-1 border rounded">
                                                Rename
                                            </button>
                                        </form>
                                    @endcan

                                    @can('delete', $category)
                                        <form method="POST"
                                              action="{{ route('categories.destroy', $category) }}"
                                              onsubmit="return confirm('Delete this category?')">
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
                            <td colspan="3" class="p-6 text-center text-gray-500">
                                No categories found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <a href="{{ route('items.index') }}"
           class="inline-block text-blue-600">
            Back to Hardware Inventory
        </a>
    </div>
</x-app-layout>
