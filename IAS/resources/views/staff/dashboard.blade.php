<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Staff Dashboard
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <h3 class="text-lg font-semibold text-gray-800 mb-6">
                Welcome, {{ auth()->user()->name }}!
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <a href="{{ route('items.index') }}"
                   class="block bg-white p-6 shadow rounded hover:bg-gray-50">
                    <h4 class="font-semibold text-gray-800">
                        Hardware Inventory
                    </h4>
                    <p class="text-gray-600 text-sm mt-2">
                        View available hardware and manage your item checkouts.
                    </p>
                </a>

                <a href="{{ route('profile.edit') }}"
                   class="block bg-white p-6 shadow rounded hover:bg-gray-50">
                    <h4 class="font-semibold text-gray-800">
                        My Profile
                    </h4>
                    <p class="text-gray-600 text-sm mt-2">
                        View and update your account information.
                    </p>
                </a>

                <a href="{{ route('staff.audit-logs') }}"
                   class="block bg-white p-6 shadow rounded hover:bg-gray-50">
                    <h4 class="font-semibold text-gray-800">
                        My Activity Log
                    </h4>
                    <p class="text-gray-600 text-sm mt-2">
                        View a history of your own actions.
                    </p>
                </a>

            </div>
        </div>
    </div>
</x-app-layout>