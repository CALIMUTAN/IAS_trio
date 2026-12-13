{{--
    Shared audit log UI.
    Expects: $tab ('auth' | 'activity'), $logs (paginator), $route (page URL), $showUser (bool)
--}}
@php
    $isAuth = $tab === 'auth';

    $badge = fn ($action) => match ($action) {
        'Login' => 'bg-black text-white',

        'Failed login', 'Lockout', 'Login denied',
        'Deleted', 'Session revoked'
            => 'border border-red-300 bg-red-50 text-red-800',

        'Suspended'
            => 'border border-amber-300 bg-amber-50 text-amber-800',

        'Reactivated'
            => 'border border-green-300 bg-green-50 text-green-800',

        default
            => 'border border-gray-300 bg-white text-gray-700',
    };

    $isAlert = fn ($action) => in_array($action, [
        'Failed login',
        'Lockout',
        'Login denied',
        'Session revoked',
    ]);

    $tabClass = fn ($active) => 'border-b-2 px-1 pb-3 text-sm font-semibold transition '
        . ($active ? 'border-black text-black' : 'border-transparent text-gray-500 hover:text-black');

    $inputClass = 'rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-black focus:outline-none focus:ring-2 focus:ring-black/15';
@endphp

<div class="space-y-6 px-4 py-8 sm:px-6 lg:px-8">

    {{-- Tabs --}}
    <div class="border-b border-gray-200">
        <nav class="-mb-px flex gap-6" aria-label="Audit log sections">
            <a href="{{ $route }}?tab=auth" class="{{ $tabClass($isAuth) }}"
               @if ($isAuth) aria-current="page" @endif>Account &amp; Security</a>
            <a href="{{ $route }}?tab=activity" class="{{ $tabClass(! $isAuth) }}"
               @if (! $isAuth) aria-current="page" @endif>Activity</a>
        </nav>
    </div>

    <p class="text-sm text-gray-600">
        @if ($isAuth)
            Logins, logouts, failed logins, lockouts and account management actions.
        @else
            Item checkouts, returns, stock changes and other actions.
        @endif
    </p>

    {{-- Filters --}}
    <form method="GET" action="{{ $route }}" class="flex flex-wrap items-end gap-3">
        <input type="hidden" name="tab" value="{{ $tab }}">

        <div class="min-w-[220px] flex-1">
            <label for="q" class="mb-1 block text-xs font-semibold text-gray-700">Search</label>
            <input id="q" name="q" value="{{ request('q') }}" placeholder="Name, action, IP address"
                   class="{{ $inputClass }} w-full">
        </div>
        <div>
            <label for="from" class="mb-1 block text-xs font-semibold text-gray-700">From</label>
            <input id="from" type="date" name="from" value="{{ request('from') }}" class="{{ $inputClass }}">
        </div>
        <div>
            <label for="to" class="mb-1 block text-xs font-semibold text-gray-700">To</label>
            <input id="to" type="date" name="to" value="{{ request('to') }}" class="{{ $inputClass }}">
        </div>

        <button type="submit"
                class="rounded-lg bg-black px-4 py-2 text-sm font-semibold text-white transition hover:bg-gray-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-black focus-visible:ring-offset-2">
            Filter
        </button>

        @if (request()->hasAny(['q', 'from', 'to']))
            <a href="{{ $route }}?tab={{ $tab }}"
               class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-800 transition hover:bg-gray-50">
                Clear
            </a>
        @endif
    </form>

    {{-- Table --}}
    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-600">
                    <tr>
                        <th class="whitespace-nowrap px-6 py-3 font-semibold">Date and time</th>
                        @if ($showUser)
                            <th class="px-6 py-3 font-semibold">User</th>
                        @endif
                        <th class="px-6 py-3 font-semibold">{{ $isAuth ? 'Event' : 'Action' }}</th>
                        @if ($isAuth)
                            <th class="px-6 py-3 font-semibold">IP address</th>
                            <th class="px-6 py-3 font-semibold">Browser</th>
                        @endif
                        <th class="px-6 py-3 font-semibold">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($logs as $log)
                        <tr class="{{ $isAuth && $isAlert($log->action) ? 'bg-red-50/60' : 'hover:bg-gray-50' }}">
                            <td class="whitespace-nowrap px-6 py-4 text-gray-600">
                                {{ $log->created_at->format('M j, Y g:i A') }}
                            </td>

                            @if ($showUser)
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ $log->user?->name ?? 'Unknown user' }}
                                </td>
                            @endif

                            <td class="px-6 py-4">
                                @if ($isAuth)
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $badge($log->action) }}">
                                        {{ $log->action }}
                                    </span>
                                @else
                                    <span class="text-gray-900">{{ $log->action }}</span>
                                @endif
                            </td>

                            @if ($isAuth)
                                <td class="whitespace-nowrap px-6 py-4 text-gray-600">{{ $log->ip_address ?? '—' }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $log->browser }}</td>
                            @endif

                            <td class="px-6 py-4 text-gray-600">{{ $log->description ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                No records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $logs->links() }}
    </div>
</div>