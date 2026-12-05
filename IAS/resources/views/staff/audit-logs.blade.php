<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">My Activity Log</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-4">
                <a href="{{ route('staff.dashboard') }}"
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">
                    &larr; Back to Dashboard
                </a>
            </div>

            <div class="bg-white shadow rounded overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-6 py-3">Date</th>
                            <th class="px-6 py-3">Action</th>
                            <th class="px-6 py-3">Details</th>
                            <th class="px-6 py-3">IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($logs as $log)
                            <tr>
                                <td class="px-6 py-3 whitespace-nowrap">
                                    {{ $log->created_at->format('M d, Y h:i A') }}
                                </td>
                                <td class="px-6 py-3">
                                    {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                </td>
                                <td class="px-6 py-3">{{ $log->description }}</td>
                                <td class="px-6 py-3">{{ $log->ip_address }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-6 text-center text-gray-500">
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