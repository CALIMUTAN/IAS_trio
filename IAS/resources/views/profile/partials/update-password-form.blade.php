<section id="update-password">
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" :value="__('Current Password')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

                <div>
            <x-input-label for="update_password_password" :value="__('New Password')" />

            <x-text-input
                id="update_password_password"
                name="password"
                type="password"
                class="mt-1 block w-full"
                autocomplete="new-password"
            />

            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />

            <!-- Password Requirements -->
            <div class="mt-3 text-sm text-gray-500">
                <p class="mb-2 font-medium">Password must contain:</p>

                <ul class="space-y-1">
                    <li id="req-length" class="text-red-500">●  At least 8 characters</li>
                    <li id="req-uppercase" class="text-red-500">●  One uppercase letter</li>
                    <li id="req-lowercase" class="text-red-500">●  One lowercase letter</li>
                    <li id="req-number" class="text-red-500">●  One number</li>
                    <li id="req-special" class="text-red-500">●  One special character</li>
                </ul>
            </div>
        </div>
        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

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