<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900">
            Super Admin Dashboard
        </h2>
    </x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">

        <h3 class="mb-6 text-lg font-semibold text-gray-900">
            Welcome, {{ auth()->user()->name }}!
        </h3>

        <x-intrusion-alert />

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">

            <a href="{{ route('users.index') }}"
               class="group rounded-lg border border-gray-200 bg-white p-6 transition hover:border-black focus:outline-none focus-visible:ring-2 focus-visible:ring-black">
                <span class="mb-4 flex h-10 w-10 items-center justify-center rounded-md bg-black text-white">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </span>
                <h4 class="font-semibold text-gray-900">User Management</h4>
                <p class="mt-1 text-sm text-gray-600">Register Admin and Staff accounts.</p>
            </a>

            <a href="{{ route('items.index') }}"
               class="group rounded-lg border border-gray-200 bg-white p-6 transition hover:border-black focus:outline-none focus-visible:ring-2 focus-visible:ring-black">
                <span class="mb-4 flex h-10 w-10 items-center justify-center rounded-md bg-black text-white">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                    </svg>
                </span>
                <h4 class="font-semibold text-gray-900">Hardware Inventory</h4>
                <p class="mt-1 text-sm text-gray-600">View and manage hardware items.</p>
            </a>

            <a href="{{ route('categories.index') }}"
               class="group rounded-lg border border-gray-200 bg-white p-6 transition hover:border-black focus:outline-none focus-visible:ring-2 focus-visible:ring-black">
                <span class="mb-4 flex h-10 w-10 items-center justify-center rounded-md bg-black text-white">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z M6 6h.008v.008H6V6Z" />
                    </svg>
                </span>
                <h4 class="font-semibold text-gray-900">Category Management</h4>
                <p class="mt-1 text-sm text-gray-600">Create and manage hardware categories.</p>
            </a>

            <a href="{{ route('activity') }}"
               class="group rounded-lg border border-gray-200 bg-white p-6 transition hover:border-black focus:outline-none focus-visible:ring-2 focus-visible:ring-black">
                <span class="mb-4 flex h-10 w-10 items-center justify-center rounded-md bg-black text-white">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
                    </svg>
                </span>
                <h4 class="font-semibold text-gray-900">Super Admin Activity Logs</h4>
                <p class="mt-1 text-sm text-gray-600">Activity Audit Log.</p>
            </a>

            <a href="{{ route('backups.index') }}"
               class="group rounded-lg border border-gray-200 bg-white p-6 transition hover:border-black focus:outline-none focus-visible:ring-2 focus-visible:ring-black">
                <span class="mb-4 flex h-10 w-10 items-center justify-center rounded-md bg-black text-white">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
                    </svg>
                </span>
                <h4 class="font-semibold text-gray-900">Backup &amp; Restore</h4>
                <p class="mt-1 text-sm text-gray-600">Create, download, and restore database backups.</p>
            </a>

        </div>
    </div>
</x-app-layout>