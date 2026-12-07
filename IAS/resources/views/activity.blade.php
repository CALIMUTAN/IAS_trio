<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900">
            {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Admin' }} Audit Log
        </h2>
    </x-slot>

    @include('audit._logs', [
        'tab'      => $tab,
        'logs'     => $logs,
        'route'    => route('activity'),
        'showUser' => true,
    ])
</x-app-layout>