<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900">
            {{ $item->exists ? 'Edit Item' : 'Add New Item' }}
        </h2>
    </x-slot>

    @php
        $input = 'block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-black focus:outline-none focus:ring-2 focus:ring-black/15';
        $label = 'mb-1.5 block text-sm font-semibold text-gray-800';
        $error = 'mt-1.5 text-sm text-red-600';
    @endphp

    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">

        <form method="POST"
              action="{{ $item->exists ? route('items.update', $item) : route('items.store') }}"
              class="rounded-lg border border-gray-200 bg-white p-6 sm:p-8">

            @csrf

            @if ($item->exists)
                @method('PUT')
            @endif

            <h3 class="text-base font-semibold text-gray-900">Item details</h3>
            <p class="mt-1 text-sm text-gray-600">
                {{ $item->exists ? 'Update the information for this item.' : 'Fill in the details of the new hardware item.' }}
            </p>

            <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- Item Name --}}
                <div class="md:col-span-2">
                    <label for="name" class="{{ $label }}">Item name</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $item->name) }}"
                           required maxlength="255" class="{{ $input }}">
                    @error('name')
                        <p class="{{ $error }}">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Category --}}
                <div>
                    <label for="category_id" class="{{ $label }}">Category</label>
                    <select id="category_id" name="category_id" required class="{{ $input }}">
                        <option value="">Select a category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id', $item->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="{{ $error }}">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Serial Number --}}
                <div>
                    <label for="serial_number" class="{{ $label }}">Serial number</label>
                    <input id="serial_number" type="text" name="serial_number"
                           value="{{ old('serial_number', $item->serial_number) }}"
                           maxlength="100" class="{{ $input }}">
                    @error('serial_number')
                        <p class="{{ $error }}">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Quantity --}}
                <div>
                    <label for="quantity" class="{{ $label }}">Quantity</label>
                    <input id="quantity" type="number" name="quantity"
                           value="{{ old('quantity', $item->quantity ?? 0) }}"
                           min="0" required class="{{ $input }}">
                    @error('quantity')
                        <p class="{{ $error }}">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status --}}
                <div>
                    <label for="status" class="{{ $label }}">Status</label>
                    <select id="status" name="status" class="{{ $input }}">
                        @foreach (\App\Models\Item::STATUSES as $key => $label_text)
                            <option value="{{ $key }}"
                                @selected(old('status', $item->status ?? 'out_of_stock') === $key)>
                                {{ $label_text }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1.5 text-xs text-gray-500">
                        Stock status follows the quantity automatically. Choose Repair to mark an item as under repair.
                    </p>
                    @error('status')
                        <p class="{{ $error }}">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Location --}}
                <div class="md:col-span-2">
                    <label for="location" class="{{ $label }}">Location</label>
                    <input id="location" type="text" name="location"
                           value="{{ old('location', $item->location) }}"
                           maxlength="255" placeholder="Example: IT Office" class="{{ $input }}">
                    @error('location')
                        <p class="{{ $error }}">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Buttons --}}
            <div class="mt-8 flex items-center gap-3">
                <button type="submit"
                        class="rounded-lg bg-black px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-gray-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-black focus-visible:ring-offset-2">
                    {{ $item->exists ? 'Update item' : 'Save item' }}
                </button>

                <a href="{{ route('items.index') }}"
                   class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-800 transition hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-black">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-app-layout>