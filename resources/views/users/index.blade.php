<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2 md:gap-0">
            <h2 class="font-semibold text-xl text-gray-800">
                User Management
            </h2>

            <div class="flex flex-col sm:flex-row gap-2 items-start sm:items-center mt-2 md:mt-0">
                <!-- Search Form -->
                <form method="GET" class="flex gap-2 flex-wrap w-full sm:w-auto">
                    <input
                        name="q"
                        value="{{ request('q') }}"
                        class="border rounded-md px-3 py-2 text-sm w-full sm:w-64"
                        placeholder="Search by name, email or employee ID..."
                    />
                    <button class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition">
                        Search
                    </button>
                    <a href="{{ route('users.index') }}"
                       class="bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-sm hover:bg-gray-400 transition">
                       Clear
                    </a>
                </form>

                <!-- Add User button -->
                <a href="{{ route('users.create') }}"
                   class="bg-green-600 text-white px-4 py-2 rounded-md text-sm hover:bg-green-700 transition">
                   Add User
                </a>
            </div>
        </div>
    </x-slot>

    <div class="p-4 space-y-4">

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-sm min-w-[800px]">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left p-3">Name</th>
                        <th class="text-left p-3">Email</th>
                        <th class="text-left p-3">Role</th>
                        <th class="text-left p-3">Employee ID</th>
                        <th class="text-left p-3">Region</th>
                        <th class="text-left p-3">Projects</th>
                        <th class="text-left p-3">Expertise</th>
                        <th class="text-left p-3">Active</th>
                        <th class="text-right p-3">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr class="border-t">
                            <td class="p-3 font-medium text-gray-900">{{ $user->name }}</td>
                            <td class="p-3">{{ $user->email }}</td>
                            <td class="p-3">{{ ucfirst($user->role) }}</td>
                            <td class="p-3">{{ $user->employee_id ?? '—' }}</td>
                            <td class="p-3">{{ $user->regionOffice?->name ?? '—' }}</td>
                            <td class="p-3">
                                @foreach($user->projects as $project)
                                    <span class="bg-gray-100 px-2 py-1 mr-1 rounded text-xs">{{ $project->name }}</span>
                                @endforeach
                            </td>
                            <td class="p-3">
                                @foreach($user->expertiseAreas as $area)
                                    <span class="bg-blue-100 px-2 py-1 mr-1 rounded text-xs">{{ $area->name }}</span>
                                @endforeach
                            </td>
                            <td class="p-3">
                                <span class="{{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} px-2 py-1 text-xs rounded">
                                    {{ $user->is_active ? 'Yes' : 'No' }}
                                </span>
                            </td>
                            <td class="p-3 text-right">
                                <!-- <a href="{{ route('users.show', $user) }}"
   class="bg-blue-600 text-white px-3 py-1 rounded text-xs">
   View
</a> -->

                                <a href="{{ route('users.edit', $user) }}"
                                   class="bg-gray-800 text-white px-3 py-1 rounded text-xs hover:bg-gray-900 transition">
                                   Edit
                                </a>
                                <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-xs hover:bg-red-700 transition"
                                        onclick="return confirm('Delete this user?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="p-6 text-center text-gray-600">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

       
    </div>
</x-app-layout>
