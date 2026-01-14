<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">
                User Details
            </h2>

            <a href="{{ route('users.edit', $user) }}" class="bg-gray-800 text-white px-4 py-2 rounded-md text-sm">
                Edit User
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto p-6">
        <div class="bg-white shadow rounded-lg p-6 space-y-4">

            <div>
                <p class="text-sm text-gray-500">Name</p>
                <p class="font-medium">{{ $user->name }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-medium">{{ $user->email }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Employee ID</p>
                <p class="font-medium">{{ $user->employee_id }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Region</p>
                <p class="font-medium">
                    {{ $user->regionOffice?->name ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Projects</p>
                <ul class="list-disc ml-5">
                    @forelse($user->projects as $project)
                        <li>{{ $project->name }}</li>
                    @empty
                        <li>—</li>
                    @endforelse
                </ul>
            </div>

            <div>
                <p class="text-sm text-gray-500">Status</p>
                <span class="px-2 py-1 rounded text-xs
                    {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $user->is_active ? 'ACTIVE' : 'INACTIVE' }}
                </span>
            </div>

        </div>
    </div>
</x-app-layout>