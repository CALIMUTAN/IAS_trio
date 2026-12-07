<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Forgot password | {{ config('app.name', 'Hardware Inventory') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">

    {{-- Page background + centering --}}
    <div class="flex min-h-screen items-center justify-center bg-[linear-gradient(135deg,#b4b2b2,#ffffff)] p-6">

        {{-- Forgot password panel --}}
        <div class="box-border min-h-[450px] w-full max-w-[560px] rounded-[20px] bg-white px-[22px] py-7 shadow-[0_24px_70px_rgba(0,0,0,0.28)] sm:p-10">

            {{-- Logo is hidden for now. Put it here later:
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="mb-6 h-10"> --}}

            <h1 class="text-2xl font-semibold text-gray-900">Forgot your password?</h1>
            <p class="mt-2 text-sm leading-relaxed text-[#202020]">
                No problem. Enter your email address and we will send you a link to choose a new password.
            </p>

            <!-- Session Status -->
            <x-auth-session-status class="mt-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="mt-8 grid gap-5">
                @csrf

                <!-- Email Address -->
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-[#202020]">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           required autofocus
                           class="box-border block w-full rounded-[10px] border border-gray-300 bg-white px-3.5 py-3 text-sm shadow-none focus:border-[#625cd8] focus:outline-none focus:ring-[3px] focus:ring-[#625cd8]/15">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Reset link button -->
                <button type="submit"
                        class="box-border block w-full cursor-pointer rounded-[10px] border-0 bg-black px-[17px] py-[15px] text-sm font-semibold text-white transition-colors hover:bg-[#625cd8] focus:outline-none focus-visible:ring-[3px] focus-visible:ring-[#625cd8]/40 focus-visible:ring-offset-2">
                    Email password reset link
                </button>

                <!-- Back to login -->
                <a href="{{ route('login') }}"
                   class="text-center text-sm text-[#625cd8] no-underline hover:text-black hover:underline">
                    ← Back to login
                </a>
            </form>

        </div>
    </div>

</body>
</html>