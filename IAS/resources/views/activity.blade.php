<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Activity log</h2></x-slot>

    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">
        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm">
                <tr class="text-left text-gray-500 text-xs uppercase">
                    <th class="p-3">When</th><th>Who</th><th>Action</th>
                </tr>
                @forelse ($logs as $log)
                    <tr class="border-t">
                        <td class="p-3 whitespace-nowrap">{{ $log->created_at->format('M j, Y g:i A') }}</td>
                        <td>{{ $log->user?->name ?? 'Deleted user' }}</td>
                        <td>{{ $log->action }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="p-6 text-center text-gray-500">No activity yet.</td></tr>
                @endforelse
            </table>
        </div>
        {{ $logs->links() }}
    </div>
</x-app-layout>