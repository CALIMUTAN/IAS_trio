<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Admin' }} Audit Log
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-6 py-3 uppercase text-xs">When</th>
                            <th class="px-6 py-3 uppercase text-xs">Who</th>
                            <th class="px-6 py-3 uppercase text-xs">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($logs as $log)
                            <tr>
                                <td class="px-6 py-3 whitespace-nowrap">
                                    {{ $log->created_at->format('M j, Y g:i A') }}
                                </td>
                                <td class="px-6 py-3">{{ $log->user?->name ?? 'Deleted user' }}</td>
                                <td class="px-6 py-3">{{ $log->action }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="p-6 text-center text-gray-500">
                                    No activity yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $logs->links() }}
            </div>

        </div>
    </div>
</x-app-layout>