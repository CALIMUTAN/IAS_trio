<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Log in | {{ config('app.name', 'Hardware Inventory') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">

    {{-- Page background + centering --}}
    <div class="flex min-h-screen items-center justify-center bg-[linear-gradient(135deg,#b4b2b2,#ffffff)] p-6">

        {{-- Login panel --}}
        <div class="box-border min-h-[450px] w-full max-w-[560px] rounded-[20px] bg-white px-[22px] py-7 shadow-[0_24px_70px_rgba(0,0,0,0.28)] sm:p-10">

            {{-- Logo is hidden for now. Put it here later:
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="mb-6 h-10"> --}}

            <h1 class="text-2xl font-semibold text-gray-900">Log in</h1>
            <p class="mt-1 text-sm text-gray-500">Enter your email and password to continue.</p>

            <!-- Session Status -->
            <x-auth-session-status class="mt-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="mt-8 grid gap-5">
                @csrf

                <!-- Email Address -->
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-[#202020]">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           required autofocus autocomplete="username"
                           class="box-border block w-full rounded-[10px] border border-gray-300 bg-white px-3.5 py-3 text-sm shadow-none focus:border-[#625cd8] focus:outline-none focus:ring-[3px] focus:ring-[#625cd8]/15">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div>
                <label for="password" class="mb-1.5 block text-sm font-semibold text-[#202020]">
                    Password
                </label>

                <div class="relative">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        class="box-border block w-full rounded-[10px] border border-gray-300 bg-white px-3.5 py-3 pr-12 text-sm shadow-none focus:border-[#625cd8] focus:outline-none focus:ring-[3px] focus:ring-[#625cd8]/15"
                    >

                    <button
                        id="togglePassword"
                        type="button"
                        aria-label="Show password"
                        aria-pressed="false"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 hover:text-gray-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#625cd8]"
                    >
                        {{-- Open eye: password is hidden --}}
                        <svg
                            id="showPasswordIcon"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            class="h-5 w-5"
                            aria-hidden="true"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7Z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>

                        {{-- Crossed-out eye: password is visible --}}
                        <svg
                            id="hidePasswordIcon"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            class="hidden h-5 w-5"
                            aria-hidden="true"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9.9 5.2A10.9 10.9 0 0 1 12 5c6.25 0 9.75 7 9.75 7a16.7 16.7 0 0 1-3.2 4.1M6.2 6.2C3.7 7.8 2.25 12 2.25 12s3.5 7 9.75 7a10.9 10.9 0 0 0 2.1-.2" />
                        </svg>
                    </button>
                </div>

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

                <!-- Remember Me + Forgot password -->
                <div class="flex items-center justify-between gap-3">
                    <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2 text-sm text-gray-600">
                        <input id="remember_me" type="checkbox" name="remember"
                               class="h-4 w-4 rounded border-gray-300 accent-[#625cd8] text-[#625cd8] focus:ring-[#625cd8]">
                        <span>Remember me</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="text-sm text-black underline hover:text-indigo-700">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <!-- Login button -->
                <button type="submit"
                        class="box-border block w-full cursor-pointer rounded-[10px] border-0 bg-black px-[17px] py-[15px] text-sm font-semibold text-white transition-colors hover:bg-[#625cd8] focus:outline-none focus-visible:ring-[3px] focus-visible:ring-[#625cd8]/40 focus-visible:ring-offset-2">
                    Log in
                </button>
            </form>

        </div>
    </div>

</body>
</html>
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
