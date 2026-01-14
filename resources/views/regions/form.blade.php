<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ $mode === 'create' ? 'Add Region Office' : 'Edit Region Office' }}
        </h2>
    </x-slot>


    <div class="flex justify-center mt-6">
        <div class="w-full max-w-md bg-white shadow-md rounded-lg p-6">
            <form method="POST" action="{{ $mode === 'create' ? route('regions.store') : route('regions.update', $regionOffice) }}">
                @csrf
                @if($mode === 'edit')
                    @method('PUT')
                @endif

                <!-- Region Name -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Region Name</label>
                    <input type="text" name="name" value="{{ old('name', $regionOffice->name) }}"
                        class="mt-1 block w-full border rounded-md px-3 py-2 text-sm"
                        required>
                    @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Code -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Code</label>
                    <input type="text" name="code" value="{{ old('code', $regionOffice->code ?? '') }}"
                        class="mt-1 block w-full border rounded-md px-3 py-2 text-sm"
                        required>
                    @error('code') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Buttons -->
                <div class="flex justify-end gap-2">
                    <a href="{{ route('regions.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 text-sm">
                        Cancel
                    </a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                        {{ $mode === 'create' ? 'Create' : 'Update' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
