<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900">Staff Management</h2>
    </x-slot>

    {{-- Wrapper shares the confirmation dialog with the form --}}
    <div
        x-data="{
            open: false,
            title: '',
            message: '',
            button: '',
            form: null,

            ask(opts) {
                this.title   = opts.title;
                this.message = opts.message;
                this.button  = opts.button;
                this.form    = opts.form;
                this.open    = true;
                this.$nextTick(() => this.$refs.cancel.focus());
            },
            confirm() {
                this.open = false;
                this.form.submit();
            },
            cancel() {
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
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- ============ Create staff account ============ --}}
        <form method="POST" action="{{ route('admin.users.store') }}"
              @submit.prevent="
                  if (! $el.reportValidity()) return;
                  ask({
                      title: 'Create this staff account?',
                      message: 'Create a Staff account for ' + $el.elements['name'].value + '?',
                      button: 'Yes, create account',
                      form: $el
                  })"
              class="rounded-lg border border-gray-200 bg-white p-6">
            @csrf
            <input type="hidden" name="role" value="staff">

            <h3 class="text-base font-semibold text-gray-900">Create staff account</h3>
            <p class="mt-1 text-sm text-gray-600">New accounts are created with the Staff role.</p>

            <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-semibold text-gray-800">Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name"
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
            </div>

            <div class="mt-6">
                <button type="submit"
                        class="rounded-lg bg-black px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-gray-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-black focus-visible:ring-offset-2">
                    Create staff account
                </button>
            </div>
        </form>

        {{-- ============ Staff accounts table ============ --}}
        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">
            <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                <h3 class="text-base font-semibold text-gray-900">Staff accounts</h3>
                <span class="text-sm text-gray-500">{{ $users->count() }} total</span>
            </div>

            @if ($users->isEmpty())
                <p class="px-6 py-10 text-center text-sm text-gray-500">
                    No staff accounts yet. Create the first one above.
                </p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-left text-gray-600">
                            <tr>
                                <th class="px-6 py-3 font-semibold">Name</th>
                                <th class="px-6 py-3 font-semibold">Email</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($users as $user)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-black text-xs font-semibold text-white">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </span>
                                            <span class="font-medium text-gray-900">{{ $user->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600">{{ $user->email }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- ============ Confirmation dialog ============ --}}
        <div x-show="open" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4"
             role="dialog" aria-modal="true" aria-labelledby="confirm-title">

            <div x-show="open" x-transition.opacity @click="cancel()"
                 class="absolute inset-0 bg-black/50"></div>

            <div x-show="open" x-transition
                 class="relative w-full max-w-md rounded-[20px] bg-white p-6 shadow-[0_24px_70px_rgba(0,0,0,0.28)]">

                <span class="mb-4 flex h-10 w-10 items-center justify-center rounded-md bg-black text-white">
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
                            class="rounded-lg bg-black px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-gray-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-black focus-visible:ring-offset-2"
                            x-text="button"></button>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>