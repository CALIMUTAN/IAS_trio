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
                    <label for="password" class="mb-1.5 block text-sm font-semibold text-[#202020]">Password</label>
                    <input id="password" type="password" name="password"
                           required autocomplete="current-password"
                           class="box-border block w-full rounded-[10px] border border-gray-300 bg-white px-3.5 py-3 text-sm shadow-none focus:border-[#625cd8] focus:outline-none focus:ring-[3px] focus:ring-[#625cd8]/15">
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