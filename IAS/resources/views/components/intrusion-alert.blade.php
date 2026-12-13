@php
    $recent = \App\Models\ActivityLog::query()
        ->where('category', 'auth')
        ->where('created_at', '>=', now()->subDay())
        ->latest()
        ->get();

    $alerts = $recent->filter(fn ($log) => in_array($log->action, ['Failed login', 'Lockout'], true));
    $failed = $alerts->where('action', 'Failed login')->count();
    $lockouts = $alerts->where('action', 'Lockout')->count();
    $latest = $alerts->first();
@endphp

@if ($failed > 0 || $lockouts > 0)
    <div role="alert"
         class="mb-6 flex flex-col gap-3 rounded-lg border border-red-300 bg-red-50 p-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-start gap-3">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-red-600 text-white">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
            </span>
            <div>
                <p class="text-sm font-semibold text-red-900">Possible intrusion attempts detected</p>
                <p class="mt-0.5 text-sm text-red-800">
                    In the last 24 hours:
                    <strong>{{ $failed }}</strong> failed {{ Str::plural('login', $failed) }}
                    and <strong>{{ $lockouts }}</strong> {{ Str::plural('lockout', $lockouts) }}.
                    @if ($latest)
                        Latest: {{ $latest->action }}
                        @if ($latest->ip_address) from {{ $latest->ip_address }} @endif
                        {{ $latest->created_at->diffForHumans() }}.
                    @endif
                </p>
            </div>
        </div>

        <a href="{{ route('activity', ['tab' => 'auth']) }}"
           class="shrink-0 rounded-lg bg-red-700 px-4 py-2 text-center text-sm font-semibold text-white transition hover:bg-red-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-700 focus-visible:ring-offset-2">
            Review login activity
        </a>
    </div>
@endif