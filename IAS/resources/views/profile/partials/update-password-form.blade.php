<section id="update-password">
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6"
          x-data="{
              pw: '',
              confirm: '',
              get rules() {
                  return [
                      { label: 'At least 8 characters', ok: this.pw.length >= 8 },
                      { label: 'One lowercase letter',  ok: /[a-z]/.test(this.pw) },
                      { label: 'One uppercase letter',  ok: /[A-Z]/.test(this.pw) },
                      { label: 'One number',            ok: /[0-9]/.test(this.pw) },
                      { label: 'One symbol (e.g. # ! @ $)', ok: /[^A-Za-z0-9]/.test(this.pw) },
                  ];
              },
              get score() { return this.rules.filter(r => r.ok).length; },
              get allMet() { return this.score === 5; },
              get label() {
                  if (this.pw.length === 0) return '';
                  return ['Very weak', 'Very weak', 'Weak', 'Fair', 'Good', 'Strong'][this.score];
              }
          }">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" :value="__('Current Password')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('New Password')" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" x-model="pw" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />

            {{-- Strength meter --}}
            <div class="mt-3" x-show="pw.length > 0" x-cloak>
                <div class="h-2 w-full overflow-hidden rounded bg-gray-200">
                    <div class="h-2 rounded transition-all duration-300"
                         :style="`width: ${score * 20}%`"
                         :class="{
                             'bg-red-500': score <= 2,
                             'bg-yellow-500': score === 3,
                             'bg-blue-500': score === 4,
                             'bg-green-500': score === 5
                         }"></div>
                </div>
                <p class="mt-1 text-sm font-medium"
                   :class="{
                       'text-red-600': score <= 2,
                       'text-yellow-600': score === 3,
                       'text-blue-600': score === 4,
                       'text-green-600': score === 5
                   }"
                   x-text="label"></p>
            </div>

            {{-- Rule checklist --}}
            <ul class="mt-2 space-y-1 text-sm">
                <template x-for="rule in rules" :key="rule.label">
                    <li class="flex items-center gap-2"
                        :class="rule.ok ? 'text-green-600' : 'text-gray-500'">
                        <span x-text="rule.ok ? '✓' : '○'"></span>
                        <span x-text="rule.label"></span>
                    </li>
                </template>
            </ul>
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" x-model="confirm" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />

            <p class="mt-2 text-sm" x-show="confirm.length > 0" x-cloak
               :class="confirm === pw ? 'text-green-600' : 'text-red-600'"
               x-text="confirm === pw ? 'Passwords match' : 'Passwords do not match'"></p>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button x-bind:disabled="!allMet || confirm !== pw"
                              class="disabled:cursor-not-allowed disabled:opacity-50">
                {{ __('Save') }}
            </x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 5000)"
                    class="text-sm font-medium text-green-600"
                >{{ __('Password changed successfully.') }}</p>
            @endif
        </div>
    </form>
</section>

@if (session('status') === 'password-updated' || $errors->updatePassword->isNotEmpty())
    <script>
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.getElementById('update-password')
                    ?.scrollIntoView({ block: 'center' });
            }, 100);
        });
    </script>
@endif