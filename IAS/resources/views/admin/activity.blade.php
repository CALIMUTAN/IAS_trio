```php
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Activity Audit Log
        </h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">

        <a href="{{ route('dashboard') }}"
           class="inline-block bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300">
            Back to Dashboard
        </a>

        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 uppercase text-xs border-b">
                        <th class="p-3">Action</th>
                        <th class="p-3">Performed by</th>
                        <th class="p-3">Date and Time</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($logs as $log)
                        <tr class="border-t">
                            <td class="p-3">
                                {{ $log->action }}
                            </td>

                            <td class="p-3">
                                {{ $log->user?->name ?? 'Deleted User' }}
                            </td>

                            <td class="p-3">
                                {{ $log->created_at->format('M d, Y h:i A') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-6 text-center text-gray-500">
                                No activity recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $logs->links() }}
    </div>
</x-app-layout>
```