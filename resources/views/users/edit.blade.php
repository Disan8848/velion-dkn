<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">
                Edit User
            </h2>

            <a href="{{ route('users.index') }}"
               class="bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-sm hover:bg-gray-400 transition">
                Back
            </a>
        </div>
    </x-slot>

    <div class="p-4">
        <div class="max-w-4xl mx-auto bg-white shadow rounded-lg p-6">

            <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-5">
                @csrf
                @method('PATCH')

                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" name="name"
                           value="{{ old('name', $user->name) }}"
                           class="mt-1 block w-full border rounded-md px-3 py-2 text-sm">
                    @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email"
                           value="{{ old('email', $user->email) }}"
                           class="mt-1 block w-full border rounded-md px-3 py-2 text-sm">
                    @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Employee ID -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Employee ID</label>
                    <input type="text" name="employee_id"
                           value="{{ old('employee_id', $user->employee_id) }}"
                           class="mt-1 block w-full border rounded-md px-3 py-2 text-sm">
                    @error('employee_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Role -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Role</label>
                    @php
    $roles = [
        'employee' => 'Employee',
        'consultant' => 'Consultant',
        'knowledge_champion' => 'Knowledge Champion',
        'gov_council_member' => 'Governance Council Member',
    ];
@endphp

<select name="role" class="mt-1 block w-full border rounded-md px-3 py-2 text-sm" required>
    @foreach($roles as $value => $label)
        <option value="{{ $value }}"
            {{ old('role', $user->role) === $value ? 'selected' : '' }}>
            {{ $label }}
        </option>
    @endforeach
</select>
                    @error('role') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Region Office -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Region</label>
                    <select name="region_office_id"
                            class="mt-1 block w-full border rounded-md px-3 py-2 text-sm">
                        <option value="">-- Select Region --</option>
                        @foreach($regions as $region)
                            <option value="{{ $region->id }}"
                                {{ old('region_office_id', $user->region_office_id) == $region->id ? 'selected' : '' }}>
                                {{ $region->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('region_office_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Projects -->
<div>
    <label class="block text-sm font-medium text-gray-700 mb-2">
        Projects
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2">
        @foreach($projects as $project)
            <label class="flex items-center gap-2 border rounded-md px-3 py-2 text-sm hover:bg-gray-50 cursor-pointer">
                <input
                    type="checkbox"
                    name="projects[]"
                    value="{{ $project->id }}"
                    class="h-4 w-4"
                    {{ in_array(
                        $project->id,
                        old('projects', $user->projects->pluck('id')->toArray())
                    ) ? 'checked' : '' }}
                >
                <span>{{ $project->name }}</span>
            </label>
        @endforeach
    </div>

    @error('projects')
        <span class="text-red-600 text-sm">{{ $message }}</span>
    @enderror
</div>


                <!-- Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Password <span class="text-gray-400">(leave blank to keep current)</span>
                    </label>
                    <input type="password" name="password"
                           class="mt-1 block w-full border rounded-md px-3 py-2 text-sm">
                    @error('password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                           class="mt-1 block w-full border rounded-md px-3 py-2 text-sm">
                </div>

                <!-- Active -->
                <div class="flex items-center gap-2">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1"
                           {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                           class="h-4 w-4">
                    <label class="text-sm font-medium text-gray-700">Active</label>
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-2 pt-4">
                    <a href="{{ route('users.index') }}"
                       class="bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-sm">
                        Cancel
                    </a>

                    <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded-md text-sm hover:bg-blue-700 transition">
                        Update User
                    </button>
                </div>

            </form>

        </div>
    </div>
</x-app-layout>
