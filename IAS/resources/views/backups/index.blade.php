<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900">Backup &amp; Restore</h2>
    </x-slot>

    @php $isSuperAdmin = auth()->user()->role === 'super_admin'; @endphp

    <div class="space-y-6 px-4 py-8 sm:px-6 lg:px-8">

        {{-- The controller flashes "success" and "error" (store() also uses "status") --}}
        @if (session('success') || session('status'))
            <div role="status" class="rounded-lg border border-green-300 bg-green-50 p-4 text-sm text-green-900">
                {{ session('success') ?? session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="rounded-lg border border-red-300 bg-red-50 p-4 text-sm text-red-900">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-lg border border-red-300 bg-red-50 p-4 text-sm text-red-900">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-gray-600">
                Create a snapshot of the database, download it, or restore the system to an earlier snapshot.
            </p>

            {{-- Backup buttons --}}
            <div class="flex shrink-0 flex-wrap items-center justify-end gap-2 sm:ml-auto">

                <form method="POST" action="{{ route('backups.store') }}">
                    @csrf
                    <button type="submit"
                            class="rounded-lg bg-black px-4 py-2 text-sm font-semibold text-white transition hover:bg-gray-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-black focus-visible:ring-offset-2">
                        Create backup now
                    </button>
                </form>

                <x-automatic-backup :settings="$settings" />

            </div>
        </div>

        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="whitespace-nowrap px-6 py-3 font-semibold">Date and time</th>
                            <th class="px-6 py-3 font-semibold">File</th>
                            <th class="px-6 py-3 font-semibold">Size</th>
                            <th class="px-6 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="backupTableBody" class="divide-y divide-gray-200">
                        @forelse ($backups as $b)
                            <tr class="hover:bg-gray-50">
                                <td class="whitespace-nowrap px-6 py-4 text-gray-600">
                                    {{ $b->date->format('M j, Y g:i A') }}
                                </td>
                                <td class="px-6 py-4 text-gray-900">
                                    {{ $b->filename }}

                                    <span class="ml-2 rounded-full border border-gray-300 px-2 py-0.5 text-xs text-gray-600">
                                        @if ($b->type === 'automatic')
                                            Automatic
                                        @elseif ($b->type === 'safety')
                                            restored
                                        @else
                                            Manual
                                        @endif
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-gray-600">{{ $b->formatted_size }}</td>
                                <td class="px-6 py-4">
                                    @if ($isSuperAdmin)
                                        <div class="flex flex-wrap items-center gap-2">

                                            {{-- Routes expect the numeric ID, not the filename --}}
                                            <a href="{{ route('backups.download', $b->id) }}"
                                               class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-800 transition hover:bg-gray-50">
                                                Download
                                            </a>

                                            <form method="POST" action="{{ route('backups.restore', $b->id) }}"
                                                  class="flex items-center gap-2"
                                                  onsubmit="return confirm('Restore this backup? Current data will be replaced. A safety backup is made first.');">
                                                @csrf
                                                <input type="password" name="password" required placeholder="Your password"
                                                       aria-label="Confirm your password to restore {{ $b->filename }}"
                                                       class="w-36 rounded-lg border border-gray-300 px-2 py-1.5 text-xs focus:border-black focus:outline-none focus:ring-2 focus:ring-black/15">
                                                <button type="submit"
                                                        class="rounded-lg bg-black px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-gray-800">
                                                    Restore
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('backups.destroy', $b->id) }}"
                                                  onsubmit="return confirm('Delete this backup file?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="rounded-lg border border-red-300 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-800 transition hover:bg-red-100">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-500">Super admin only</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                                    No backups yet. Click "Create backup now".
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Automatic table refresh --}}
    <script>
        const backupTable = document.getElementById('backupTableBody');
        let refreshing = false;

        function canRefresh() {
            return !document.querySelector('dialog[open]') &&
                !backupTable.contains(document.activeElement) &&
                !backupTable.querySelector('input[type="password"]:not(:placeholder-shown)');
        }

        async function refreshBackupTable() {
            if (refreshing || !canRefresh()) return;

            refreshing = true;

            try {
                const response = await fetch(window.location.href, {
                    cache: 'no-store'
                });

                if (!response.ok) return;

                const html = await response.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const updatedTable = doc.getElementById('backupTableBody');

                if (updatedTable && canRefresh() &&
                    backupTable.innerHTML !== updatedTable.innerHTML) {
                    backupTable.innerHTML = updatedTable.innerHTML;
                }
            } catch (error) {
                console.error('Backup table refresh failed:', error);
            } finally {
                refreshing = false;
            }
        }

        setInterval(refreshBackupTable, 10000);
    </script>

</x-app-layout>