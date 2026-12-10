
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <h3 class="text-lg font-semibold mb-4">
                Welcome, {{ auth()->user()->name }}!
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <a href="{{ route('items.index') }}"
                   class="bg-white p-6 shadow rounded">
                    <h4 class="font-semibold">Hardware Inventory</h4>
                    <p class="text-gray-600 text-sm mt-2">
                        Manage hardware items and records.
                    </p>
                </a>

                    <a href="{{ route('categories.index') }}"
                    class="bg-white p-6 shadow rounded">
                        <h4 class="font-semibold">Category Management</h4>
                        <p class="text-gray-600 text-sm mt-2">
                            Create and manage hardware categories.
                        </p>
                    </a>

                <a href="{{ route('activity') }}" 
                   class="bg-white p-6 shadow rounded">
                    <h4 class="font-semibold">Activity Logs</h4>
                    <p class="text-gray-600 text-sm mt-2">
                       Activity Audit Log
                    </p>
                </a>
                
                <a href="{{ route('admin.users') }}"
                    class="bg-white p-6 shadow rounded">
                        <h4 class="font-semibold">Staff Management</h4>
                        <p class="text-gray-600 text-sm mt-2">
                            Create and view Staff accounts.
                        </p>
                    </a>
            </div>
        </div>
    </div>
</x-app-layout>
