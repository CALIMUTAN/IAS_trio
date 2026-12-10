
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Staff Account Management
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4">

            @if(session('ok'))
                <div class="bg-green-100 p-3 rounded mb-4">
                    {{ session('ok') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 p-3 rounded mb-4">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            <a href="{{ route('admin.dashboard') }}"
                class="inline-block bg-gray-600 text-black px-4 py-2 rounded hover:bg-gray-700 mb-4">
                    Back to Dashboard
                </a>
            <div class="bg-white p-6 shadow rounded">
                <h3 class="font-semibold mb-4">
                    Create Staff Account
                </h3>

                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label>Name</label>
                        <input name="name" type="text" required
                               class="w-full border-gray-300 rounded">
                    </div>

                    <div class="mb-4">
                        <label>Email</label>
                        <input name="email" type="email" required
                               class="w-full border-gray-300 rounded">
                    </div>

                    <div class="mb-4">
                        <label>Password</label>
                        <input name="password" type="password" required
                               class="w-full border-gray-300 rounded">
                    </div>

                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded">
                        Create Staff Account
                    </button>
                </form>
            </div>

            <div class="bg-white p-6 shadow rounded mt-6">
                <h3 class="font-semibold mb-4">Staff Accounts</h3>

                @forelse($users as $user)
                    <div class="border-b py-3">
                        <p class="font-medium">{{ $user->name }}</p>
                        <p class="text-sm text-gray-600">{{ $user->email }}</p>
                    </div>
                @empty
                    <p class="text-gray-500">No staff accounts found.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
