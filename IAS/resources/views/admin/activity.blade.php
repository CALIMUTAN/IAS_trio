<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Audit Log
        </h2>
    </x-slot>

    @include('audit._logs', [
        'route'    => route('activity'),
        'showUser' => true,
    ])
</x-app-layout>