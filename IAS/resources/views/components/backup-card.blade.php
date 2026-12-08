<a href="{{ route('backup.index') }}"
   class="group rounded-lg border border-gray-200 bg-white p-6 transition hover:border-black focus:outline-none focus-visible:ring-2 focus-visible:ring-black">

    <span class="mb-4 flex h-10 w-10 items-center justify-center rounded-md bg-black text-white">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
             stroke-width="1.5" stroke="currentColor">
            <ellipse cx="12" cy="5" rx="8" ry="3" />
            <path d="M4 5v14c0 4 16 4 16 0V5M4 12c0 4 16 4 16 0" />
        </svg>
    </span>

    <h4 class="font-semibold text-gray-900">
        {{ auth()->user()->isSuperAdmin() ? 'Backup and Restore' : 'Database Backup' }}
    </h4>

    <p class="mt-1 text-sm text-gray-600">
        Create and manage database backups.
    </p>

</a>