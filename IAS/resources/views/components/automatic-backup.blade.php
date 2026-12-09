@props(['settings'])

<div x-data="{ frequency: @js(old('frequency', $settings->frequency)) }">

    <button type="button" onclick="document.getElementById('backupModal').showModal()"
        class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold hover:bg-gray-50">
        Automatic backup
    </button>

    <dialog id="backupModal"
        class="m-auto w-11/12 max-w-md rounded-lg border bg-white p-6 shadow-xl backdrop:bg-black/40">

        <h3 class="mb-4 text-lg font-semibold">Automatic Backup Settings</h3>

        <form method="POST" action="{{ route('backups.settings') }}" class="space-y-4">
            @csrf

            <label class="flex items-center gap-2 text-sm">
                <input type="hidden" name="enabled" value="0">
                <input type="checkbox" name="enabled" value="1"
                    @checked(old('enabled', $settings->enabled))>
                Enable automatic backup
            </label>

            <div>
                <label class="text-sm font-medium">Frequency</label>
                <select name="frequency" x-model="frequency" class="w-full rounded-lg border-gray-300 text-sm">
                    <option value="daily">Daily</option>
                    <option value="weekly">Weekly</option>
                    <option value="monthly">Monthly</option>
                </select>
            </div>

            <div x-show="frequency === 'weekly'">
                <label class="text-sm font-medium">Day of the week</label>
                <select name="day_of_week" class="w-full rounded-lg border-gray-300 text-sm">
                    @foreach (['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $i => $day)
                        <option value="{{ $i }}" @selected(old('day_of_week', $settings->day_of_week ?? 0) == $i)>
                            {{ $day }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div x-show="frequency === 'monthly'">
                <label class="text-sm font-medium">Day of the month</label>
                <select name="day_of_month" class="w-full rounded-lg border-gray-300 text-sm">
                    @for ($day = 1; $day <= 31; $day++)
                        <option value="{{ $day }}" @selected(old('day_of_month', $settings->day_of_month ?? 1) == $day)>
                            {{ $day }}
                        </option>
                    @endfor
                </select>
            </div>

            <div>
                <label class="text-sm font-medium">Backup time</label>
                <input type="time" name="backup_time" required
                    value="{{ old('backup_time', substr($settings->backup_time, 0, 5)) }}"
                    class="w-full rounded-lg border-gray-300 text-sm">
                <p class="text-xs text-gray-500">Timezone: Asia/Manila</p>
            </div>

            <div>
                <label class="text-sm font-medium">Retention</label>
                <select name="retention_days" class="w-full rounded-lg border-gray-300 text-sm">
                    @foreach ([7, 15, 30, 60, 90] as $days)
                        <option value="{{ $days }}" @selected(old('retention_days', $settings->retention_days) == $days)>
                            {{ $days }} days
                        </option>
                    @endforeach
                    <option value="forever" @selected(old('retention_days', $settings->retention_days ?? 'forever') === 'forever')>
                        Keep forever
                    </option>
                </select>
                <p class="text-xs text-gray-500">Applies only to automatic backups.</p>
            </div>

            <div class="rounded-lg bg-gray-50 p-3 text-xs text-gray-600">
                <p>Status: {{ $settings->enabled ? 'Enabled' : 'Disabled' }}</p>
                <p>Last backup: {{ $settings->last_backup_at ? \Carbon\Carbon::parse($settings->getRawOriginal('last_backup_at'), 'UTC')->setTimezone('Asia/Manila')->format('M j, Y g:i A') : 'None' }}</p>
                <p>Next backup: {{ $settings->enabled && $settings->next_backup_at ? \Carbon\Carbon::parse($settings->getRawOriginal('next_backup_at'), 'UTC')->setTimezone('Asia/Manila')->format('M j, Y g:i A') : 'Not scheduled' }}</p>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('backupModal').close()"
                    class="rounded-lg border px-4 py-2 text-sm">
                    Cancel
                </button>

                <button type="submit" class="rounded-lg bg-black px-4 py-2 text-sm text-white">
                    Save settings
                </button>
            </div>
        </form>
    </dialog>
</div>
