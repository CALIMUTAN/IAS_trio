<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900">User Management</h2>
    </x-slot>

    {{-- Everything lives inside this wrapper so the confirmation dialog can be shared --}}
    <div
        x-data="{
            open: false,
            title: '',
            message: '',
            button: '',
            form: null,
            select: null,
            original: null,

            ask(opts) {
                this.title    = opts.title;
                this.message  = opts.message;
                this.button   = opts.button;
                this.form     = opts.form;
                this.select   = opts.select || null;
                this.original = opts.original || null;
                this.open     = true;
                this.$nextTick(() => this.$refs.cancel.focus());
            },

            confirm() {
                this.open = false;
                this.form.submit();
            },

            cancel() {
                // put the dropdown back to its old value if a role change was cancelled
                if (this.select) this.select.value = this.original;
                this.open = false;
            }
        }"
        @keydown.escape.window="if (open) cancel()"
        class="space-y-6 px-4 py-8 sm:px-6 lg:px-8">

        {{-- Flash + validation messages --}}
        @if (session('ok'))
            <div class="rounded-lg border border-gray-900 bg-white px-4 py-3 text-sm text-gray-900">
                {{ session('ok') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">
                @foreach ($errors->all() as $e)
                    <div>{{ $e }}</div>
                @endforeach
            </div>
        @endif

        {{-- ============ Add user ============ --}}
        <form method="POST" action="{{ route('users.store') }}"
              @submit.prevent="
                  if (! $el.reportValidity()) return;
                  ask({
                      title: 'Add this user?',
                      message: 'Create ' + $el.elements['role'].options[$el.elements['role'].selectedIndex].text
                               + ' account for ' + $el.elements['name'].value + '?',
                      button: 'Yes, add user',
                      form: $el
                  })"
              class="rounded-lg border border-gray-200 bg-white p-6">
            @csrf

            <h3 class="text-base font-semibold text-gray-900">Add user</h3>
            <p class="mt-1 text-sm text-gray-600">Create an Admin or Staff account.</p>

            <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-semibold text-gray-800">Name</label>
                    <input id="name" name="name" value="{{ old('name') }}" required autocomplete="name"
                           class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-black focus:outline-none focus:ring-2 focus:ring-black/15">
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-gray-800">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="off"
                           class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-black focus:outline-none focus:ring-2 focus:ring-black/15">
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold text-gray-800">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                           class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-black focus:outline-none focus:ring-2 focus:ring-black/15">
                    <p class="mt-1 text-xs text-gray-500">At least 8 characters.</p>
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-gray-800">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-black focus:outline-none focus:ring-2 focus:ring-black/15">
                </div>

                <div>
                    <label for="role" class="mb-1.5 block text-sm font-semibold text-gray-800">Role</label>
                    <select id="role" name="role"
                            class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-black focus:outline-none focus:ring-2 focus:ring-black/15">
                        <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                        <option value="staff" @selected(old('role', 'staff') === 'staff')>Staff</option>
                    </select>
                </div>
            </div>

            <div class="mt-6">
                <button type="submit"
                        class="rounded-lg bg-black px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-gray-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-black focus-visible:ring-offset-2">
                    Add user
                </button>
            </div>
        </form>

        {{-- ============ Users table ============ --}}
        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">
            <div class="border-b border-gray-200 px-6 py-4">
                <h3 class="text-base font-semibold text-gray-900">All users</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Name</th>
                            <th class="px-6 py-3 font-semibold">Email</th>
                            <th class="px-6 py-3 font-semibold">Role</th>
                            <th class="px-6 py-3 font-semibold">Status</th>
                            <th class="px-6 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($users as $u)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-black text-xs font-semibold text-white">
                                            {{ strtoupper(substr($u->name, 0, 1)) }}
                                        </span>
                                        <span class="font-medium text-gray-900">{{ $u->name }}</span>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-gray-600">{{ $u->email }}</td>

                                <td class="px-6 py-4">
                                    @if ($u->id === auth()->id() || $u->isSuperAdmin())
                                        <span class="inline-flex items-center gap-2 text-gray-600">
                                            {{ \App\Models\User::ROLES[$u->role] ?? ucfirst($u->role) }}

                                            @if ($u->id === auth()->id())
                                                <span class="rounded-full bg-black px-2 py-0.5 text-xs font-medium text-white">You</span>
                                            @endif
                                        </span>
                                    @else
                                        <form method="POST" action="{{ route('users.role', $u) }}">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role"
                                                    data-original="{{ $u->role }}"
                                                    @change="ask({
                                                        title: 'Change role?',
                                                        message: 'Change the role of ' + @js($u->name) + ' to ' + $el.options[$el.selectedIndex].text + '?',
                                                        button: 'Yes, change role',
                                                        form: $el.form,
                                                        select: $el,
                                                        original: $el.dataset.original
                                                    })"
                                                    aria-label="Change role for {{ $u->name }}"
                                                    class="rounded-lg border border-gray-300 py-1.5 pl-3 pr-8 text-sm focus:border-black focus:outline-none focus:ring-2 focus:ring-black/15">
                                                @foreach (['admin' => 'Admin', 'staff' => 'Staff'] as $key => $label)
                                                    <option value="{{ $key }}" @selected($u->role === $key)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    @endif
                                </td>

                                {{-- ============ Account status ============ --}}
                                <td class="px-6 py-4">
                                    @if ($u->is_suspended)
                                        <span class="inline-flex rounded-full border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700">
                                            Suspended
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full border border-green-200 bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">
                                            Active
                                        </span>
                                    @endif
                                </td>

                                {{-- ============ Account actions ============ --}}
                                <td class="px-6 py-4">

                                    @if ($u->id !== auth()->id() && ! $u->isSuperAdmin())

                                        <div class="flex items-center gap-2">

                                            @if ($u->is_suspended)

                                                {{-- Reactivate account --}}
                                                <form method="POST"
                                                      action="{{ route('users.reactivate', $u) }}"
                                                      @submit.prevent="ask({
                                                          title: 'Reactivate account?',
                                                          message: 'Are you sure you want to reactivate ' + @js($u->name) + '? This user will regain access to the system.',
                                                          button: 'Reactivate',
                                                          form: $el
                                                      })">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="rounded-lg border border-green-300 px-3 py-1.5 text-xs font-semibold text-green-700 transition hover:bg-green-50">
                                                        Reactivate
                                                    </button>
                                                </form>

                                            @else

                                                {{-- Suspend account --}}
                                                <form method="POST"
                                                      action="{{ route('users.suspend', $u) }}"
                                                      @submit.prevent="ask({
                                                          title: 'Suspend account?',
                                                          message: 'Are you sure you want to suspend ' + @js($u->name) + '? This user will no longer be able to log in.',
                                                          button: 'Suspend',
                                                          form: $el
                                                      })">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-100">
                                                        Suspend
                                                    </button>
                                                </form>

                                            @endif

                                            {{-- Delete account: Super Admin only --}}
                                            @if (auth()->user()->isSuperAdmin())

                                                <form method="POST"
                                                      action="{{ route('users.destroy', $u) }}"
                                                      @submit.prevent="ask({
                                                          title: 'Delete account?',
                                                          message: 'Are you sure you want to delete ' + @js($u->name) + '? This account will be removed from User Management.',
                                                          button: 'Delete',
                                                          form: $el
                                                      })">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="rounded-lg border border-red-300 px-3 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-50">
                                                        Delete
                                                    </button>
                                                </form>

                                            @endif

                                        </div>

                                    @else

                                        <span class="text-xs text-gray-400">
                                            Protected
                                        </span>

                                    @endif

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ============ Confirmation dialog ============ --}}
        <div x-show="open" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4"
             role="dialog" aria-modal="true" aria-labelledby="confirm-title">

            {{-- backdrop --}}
            <div x-show="open" x-transition.opacity @click="cancel()"
                 class="absolute inset-0 bg-black/50"></div>

            {{-- panel --}}
            <div x-show="open" x-transition
                 class="relative w-full max-w-md rounded-[20px] bg-white p-6 shadow-[0_24px_70px_rgba(0,0,0,0.28)]">

                {{-- Original icon: hidden only for Suspend, Reactivate and Delete --}}
                <span x-show="!['Suspend', 'Reactivate', 'Delete'].includes(button)"
                      class="mb-4 flex h-10 w-10 items-center justify-center rounded-md bg-black text-white">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" />
                    </svg>
                </span>

                <h3 id="confirm-title" class="text-lg font-semibold text-gray-900" x-text="title"></h3>
                <p class="mt-1 text-sm text-gray-600" x-text="message"></p>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" x-ref="cancel" @click="cancel()"
                            class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-800 transition hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-black">
                        Cancel
                    </button>

                    <button type="button" @click="confirm()"
                            :class="button === 'Delete'
                                ? 'bg-red-700 hover:bg-red-800'
                                : 'bg-black hover:bg-gray-800'"
                            class="rounded-lg px-4 py-2.5 text-sm font-semibold text-white transition focus:outline-none focus-visible:ring-2 focus-visible:ring-black focus-visible:ring-offset-2"
                            x-text="button"></button>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>