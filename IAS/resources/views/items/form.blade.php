
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            {{ $item->exists ? 'Edit Item' : 'Add New Item' }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-white shadow rounded p-6">

            <form method="POST"
                  action="{{ $item->exists ? route('items.update', $item) : route('items.store') }}"
                  class="space-y-4">

                @csrf

                @if ($item->exists)
                    @method('PUT')
                @endif

                {{-- Item Name --}}
                <div>
                    <label class="block font-medium text-sm text-gray-700">
                        Item Name
                    </label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $item->name) }}"
                        required
                        maxlength="255"
                        class="w-full rounded border-gray-300"
                    >
                    @error('name')
                        <p class="text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Category --}}
                
                <div>
                    <label class="block font-medium text-sm text-gray-700">
                        Category
                    </label>

                    <select name="category_id" required
                            class="w-full rounded border-gray-300">
                        <option value="">Select a category</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id', $item->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <p class="text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Serial Number --}}
                <div>
                    <label class="block font-medium text-sm text-gray-700">
                        Serial Number
                    </label>
                    <input
                        type="text"
                        name="serial_number"
                        value="{{ old('serial_number', $item->serial_number) }}"
                        maxlength="100"
                        class="w-full rounded border-gray-300"
                    >
                    @error('serial_number')
                        <p class="text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Quantity --}}
                <div>
                    <label class="block font-medium text-sm text-gray-700">
                        Quantity
                    </label>
                    <input
                        type="number"
                        name="quantity"
                        value="{{ old('quantity', $item->quantity ?? 0) }}"
                        min="0"
                        required
                        class="w-full rounded border-gray-300"
                    >
                    @error('quantity')
                        <p class="text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status --}}
                <div>
                    <label class="block font-medium text-sm text-gray-700">
                        Status
                    </label>
                    <select
                        name="status"
                        class="w-full rounded border-gray-300"
                    >
                        @foreach (\App\Models\Item::STATUSES as $key => $label)
                            <option
                                value="{{ $key }}"
                                @selected(old('status', $item->status ?? 'out_of_stock') === $key)
                            >
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Location --}}
                <div>
                    <label class="block font-medium text-sm text-gray-700">
                        Location
                    </label>
                    <input
                        type="text"
                        name="location"
                        value="{{ old('location', $item->location) }}"
                        maxlength="255"
                        placeholder="Example: IT Office"
                        class="w-full rounded border-gray-300"
                    >
                    @error('location')
                        <p class="text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Buttons --}}
                <div class="flex gap-2 pt-3">
                    <button
                        type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded"
                    >
                        {{ $item->exists ? 'Update Item' : 'Save Item' }}
                    </button>

                    <a
                        href="{{ route('items.index') }}"
                        class="px-4 py-2 bg-gray-200 rounded"
                    >
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
