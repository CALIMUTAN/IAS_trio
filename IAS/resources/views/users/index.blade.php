<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Users &amp; roles</h2></x-slot>

    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if (session('ok'))<div class="p-3 bg-green-100 text-green-800 rounded">{{ session('ok') }}</div>@endif
        @if ($errors->any())
            <div class="p-3 bg-red-100 text-red-800 rounded text-sm">
                @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
        @endif

        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm">
                <tr class="text-left text-gray-500 text-xs uppercase">
                    <th class="p-3">Name</th><th>Email</th><th>Role</th>
                </tr>
                @foreach ($users as $u)
                    <tr class="border-t">
                        <td class="p-3">{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td class="py-2">
                            @if ($u->id === auth()->id())
                                <span class="text-gray-500">{{ \App\Models\User::ROLES[$u->role] }} (you)</span>
                            @else
                                <form method="POST" action="{{ route('users.role', $u) }}">
                                    @csrf @method('PATCH')
                                    <select name="role" onchange="this.form.submit()" class="rounded border-gray-300 text-sm">
                                      @foreach (['admin' => 'Admin', 'staff' => 'Staff'] as $key => $label)
                                        <option value="{{ $key }}" @selected($u->role === $key)>
                                            {{ $label }}
                                        </option>
                                        @endforeach
                                    </select>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>

        <a href="{{ route('superadmin.dashboard') }}"
        class="inline-block bg-gray-600 text-black px-4 py-2 rounded hover:bg-gray-700 mb-4">
            Back to Dashboard
        </a>
        <form method="POST" action="{{ route('users.store') }}" class="bg-white shadow rounded p-6 space-y-3">
            @csrf
            <h3 class="font-semibold">Add user</h3>
            <div class="grid grid-cols-2 gap-3">
                <input name="name" value="{{ old('name') }}" placeholder="Name" required class="rounded border-gray-300">
                <input name="email" type="email" value="{{ old('email') }}" placeholder="Email" required class="rounded border-gray-300">
                <input name="password" type="password" placeholder="Password (min 8)" required class="rounded border-gray-300">
                <select name="role" class="rounded border-gray-300">
                   <option value="admin">Admin</option>
                    <option value="staff">Staff</option>
                </select>
            </div>
            <button class="px-4 py-2 rounded bg-blue-600 text-white">Add user</button>
        </form>
    </div>
</x-app-layout>