<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900">My Audit Log</h2>
    </x-slot>

    @include('audit._logs', [
        'tab'      => $tab,
        'logs'     => $logs,
        'route'    => route('staff.audit-logs'),
        'showUser' => false,
    ])
</x-app-layout>