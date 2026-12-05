<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Admin Management
        </h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

        @if (session('ok'))
            <div class="p-3 bg-green-100 text-green-800 rounded">
                {{ session('ok') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-3 bg-red-100 text-red-800 rounded">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- Registered Users -->
        <div class="bg-white shadow rounded p-6">

            <h3 class="font-semibold text-lg mb-4">
                Registered Accounts
            </h3>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">

                    <thead>
                        <tr class="text-left text-gray-500 uppercase">
                            <th class="p-3">Name</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Role</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $user)
                            <tr class="border-t">
                                <td class="p-3">
                                    {{ $user->name }}
                                </td>

                                <td class="p-3">
                                    {{ $user->email }}
                                </td>

                                <td class="p-3">
                                    {{ \App\Models\User::ROLES[$user->role] ?? $user->role }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="p-4 text-center text-gray-500">
                                    No accounts registered yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>


        <!-- Register Account -->
        <div class="bg-white shadow rounded p-6">

            <h3 class="font-semibold text-lg mb-4">
                Register New Account
            </h3>

            <form method="POST" action="{{ route('users.store') }}"
                  class="space-y-4">

                @csrf

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Full Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        class="w-full rounded border-gray-300"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full rounded border-gray-300"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        required
                        class="w-full rounded border-gray-300"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        required
                        class="w-full rounded border-gray-300"
                    >
                </div>

                <!-- Super Admin can select role -->
                <div>
                    <label class="block text-sm font-medium mb-1">
                        Account Role
                    </label>

                    <select
                        name="role"
                        required
                        class="w-full rounded border-gray-300"
                    >
                        <option value="">Select Role</option>
                        <option value="admin" @selected(old('role') === 'admin')>
                            Admin
                        </option>
                        <option value="staff" @selected(old('role') === 'staff')>
                            Staff
                        </option>
                    </select>
                </div>

                <button
                    type="submit"
                    class="px-5 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
                >
                    Register Account
                </button>

            </form>
        </div>

    </div>
</x-app-layout>
