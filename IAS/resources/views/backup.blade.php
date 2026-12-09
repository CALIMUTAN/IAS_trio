<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900">
            Backup and Restore
        </h2>
    </x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">

        @if (session('success'))
            <div class="mb-4 rounded-md bg-green-50 p-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-md bg-red-50 p-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @error('backup_file')
            <div class="mb-4 rounded-md bg-red-50 p-3 text-sm text-red-700">
                {{ $message }}
            </div>
        @enderror

        <div class="mb-6 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">
                Backup History
            </h3>

            <div class="flex items-center gap-3">

            @if (auth()->user()->isSuperAdmin())
                <form method="POST"
                    action="{{ route('backup.upload') }}"
                    enctype="multipart/form-data">
                    @csrf

                    <input type="file"
                        name="backup_file"
                        accept=".sqlite"
                        class="hidden"
                        id="backup_file"
                        onchange="if (this.files.length) this.form.submit()">

                    <label for="backup_file"
                        class="cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-sm hover:bg-gray-100">
                        Upload Backup
                    </label>
                </form>
            @endif

            <form method="POST" action="{{ route('backup.store') }}">
                @csrf

                <button type="submit"
                    class="rounded-md bg-black px-4 py-2 text-sm text-white hover:bg-gray-800">
                    Create Backup
                </button>
            </form>

        </div>
        </div>

        <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
            <table class="w-full text-left text-sm">
                <thead class="border-b bg-gray-50 text-gray-600">
                    <tr>
                        <th class="p-4">Filename</th>
                        <th class="p-4">Size</th>
                        <th class="p-4">Created By</th>
                        <th class="p-4">Date Created</th>
                        @if (auth()->user()->isSuperAdmin())
                          <th class="p-4">Actions</th>
                        @endif
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @forelse ($backups as $backup)
                        <tr>
                            <td class="p-4">{{ $backup->filename }}</td>
                            <td class="p-4">
                                {{ number_format($backup->size / 1024, 2) }} KB
                            </td>
                            <td class="p-4">{{ $backup->created_by }}</td>
                            <td class="p-4">{{ $backup->created_at }}</td>
                            @if (auth()->user()->isSuperAdmin())
                            <td class="p-4">
                                <div class="flex items-center gap-3">

                                    <a href="{{ route('backup.download', $backup->id) }}"
                                    class="text-sm font-medium text-gray-700 hover:text-black">
                                        Download
                                    </a>

                                    <form method="POST"
                                        action="{{ route('backup.destroy', $backup->id) }}"
                                        onsubmit="return confirm('Are you sure you want to delete this backup?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-sm font-medium text-red-600 hover:text-red-800">
                                            Delete
                                        </button>

                                    </form>

                                </div>
                            </td>
                        @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isSuperAdmin() ? 5 : 4 }}"  class="p-6 text-center text-gray-500">
                                No backups available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>