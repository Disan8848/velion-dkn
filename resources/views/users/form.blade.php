<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ $mode === 'create' ? 'Create User' : 'Edit User' }}
        </h2>
    </x-slot>

    <div class="flex justify-center mt-6">
        <div class="w-full max-w-md bg-white p-6 rounded-lg shadow">

            <form
                action="{{ $mode === 'create' ? route('users.store') : route('users.update', $user) }}"
                method="POST"
                class="space-y-4"
            >
                @csrf
                @if($mode === 'edit')
                    @method('PATCH')
                @endif

                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" name="name"
                           value="{{ old('name', $user->name ?? '') }}"
                           class="mt-1 block w-full border rounded-md px-3 py-2 text-sm"
                           required>
                    @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email"
                           value="{{ old('email', $user->email ?? '') }}"
                           class="mt-1 block w-full border rounded-md px-3 py-2 text-sm"
                           required>
                    @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Password
                        @if($mode === 'edit')
                            <span class="text-xs text-gray-500">(leave blank to keep current)</span>
                        @endif
                    </label>
                    <input type="password" name="password"
                           class="mt-1 block w-full border rounded-md px-3 py-2 text-sm"
                           {{ $mode === 'create' ? 'required' : '' }}>
                    @error('password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                           class="mt-1 block w-full border rounded-md px-3 py-2 text-sm"
                           {{ $mode === 'create' ? 'required' : '' }}>
                </div>

                <!-- Employee ID -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Employee ID</label>
                    <input type="text" name="employee_id"
                           value="{{ old('employee_id', $user->employee_id ?? '') }}"
                           class="mt-1 block w-full border rounded-md px-3 py-2 text-sm"
                           required>
                    @error('employee_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Role -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Role</label>
                    <select name="role"
                            class="mt-1 block w-full border rounded-md px-3 py-2 text-sm"
                            required>
                        <option value="">-- Select Role --</option>
                        <option value="admin" {{ old('role', $user->role ?? '') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="consultant" {{ old('role', $user->role ?? '') === 'consultant' ? 'selected' : '' }}>Consultant</option>
                        <option value="champion" {{ old('role', $user->role ?? '') === 'champion' ? 'selected' : '' }}>Knowledge Champion</option>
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
                                {{ old('region_office_id', $user->region_office_id ?? '') == $region->id ? 'selected' : '' }}>
                                {{ $region->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('region_office_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Active (IMPORTANT FIX) -->
                <div class="flex items-center gap-2">
                    <!-- Hidden field ensures false is sent -->
                    <input type="hidden" name="is_active" value="0">

                    <input type="checkbox" name="is_active" value="1"
                           {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }}
                           class="h-4 w-4">
                    <label class="text-sm font-medium text-gray-700">Active</label>
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-2 pt-2">
                    <a href="{{ route('users.index') }}"
                       class="bg-gray-300 px-4 py-2 rounded-md hover:bg-gray-400">
                        Cancel
                    </a>

                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                        {{ $mode === 'create' ? 'Create User' : 'Update User' }}
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
