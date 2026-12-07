<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900">
            Staff Dashboard
        </h2>
    </x-slot>

    @php
        $cards = [
            [
                'title' => 'Hardware Inventory',
                'desc'  => 'View available hardware and manage your item checkouts.',
                'route' => 'items.index',
                'icon'  => 'm21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9',
            ],
            [
                'title' => 'My Profile',
                'desc'  => 'View and update your account information.',
                'route' => 'profile.edit',
                'icon'  => 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z',
            ],
            [
                'title' => 'My Audit Log',
                'desc'  => 'View a history of your own actions.',
                'route' => 'staff.audit-logs',
                'icon'  => 'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z',
            ],
        ];
    @endphp

    <div class="px-4 py-8 sm:px-6 lg:px-8">

        <h3 class="mb-6 text-lg font-semibold text-gray-900">
            Welcome, {{ auth()->user()->name }}!
        </h3>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($cards as $card)
                <a href="{{ route($card['route']) }}"
                   class="rounded-lg border border-gray-200 bg-white p-6 transition hover:border-black focus:outline-none focus-visible:ring-2 focus-visible:ring-black">
                    <span class="mb-4 flex h-10 w-10 items-center justify-center rounded-md bg-black text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}" />
                        </svg>
                    </span>
                    <h4 class="font-semibold text-gray-900">{{ $card['title'] }}</h4>
                    <p class="mt-1 text-sm text-gray-600">{{ $card['desc'] }}</p>
                </a>
            @endforeach
        </div>
    </div>
</x-app-layout>