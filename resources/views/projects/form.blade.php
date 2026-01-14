<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ $mode === 'create' ? 'Add Project / Client' : 'Edit Project / Client' }}
        </h2>
    </x-slot>

    <div class="flex justify-center py-8 px-4">
        <div class="w-full max-w-md bg-white rounded-lg shadow p-6">

            <!-- Success / Error Messages -->
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST"
                  action="{{ $mode === 'create' ? route('projects.store') : route('projects.update', $project) }}">
                @csrf
                @if($mode === 'edit')
                    @method('PUT')
                @endif

                <!-- Project Name -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Project / Client Name</label>
                    <input type="text" name="name"
                           value="{{ old('name', $project->name) }}"
                           class="mt-1 block w-full border rounded-md px-3 py-2 text-sm"
                           required>
                    @error('name')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Project Code -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Code</label>
                    <input type="text" name="code"
                           value="{{ old('code', $project->code ?? '') }}"
                           class="mt-1 block w-full border rounded-md px-3 py-2 text-sm"
                           required>
                    @error('code')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Region Office -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Region Office</label>
                    <select name="region_office_id"
                            class="mt-1 block w-full border rounded-md px-3 py-2 text-sm"
                            required>
                        <option value="">Select Region</option>
                        @foreach($regions as $region)
                            <option value="{{ $region->id }}"
                                {{ old('region_office_id', $project->region_office_id) == $region->id ? 'selected' : '' }}>
                                {{ $region->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('region_office_id')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Start Date -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Start Date</label>
                    <input type="date" name="start_date"
                           value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}"
                           class="mt-1 block w-full border rounded-md px-3 py-2 text-sm">
                    @error('start_date')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Status -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <select name="status"
                            class="mt-1 block w-full border rounded-md px-3 py-2 text-sm"
                            required>
                        <option value="">Select Status</option>
                        @foreach(['active','inactive','on_hold'] as $status)
                            <option value="{{ $status }}"
                                {{ old('status', $project->status) === $status ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_',' ', $status)) }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <span class="text-red-600 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex justify-end gap-2">
                    <a href="{{ route('projects.index') }}"
                       class="bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-sm hover:bg-gray-400 transition">
                       Cancel
                    </a>
                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition">
                        {{ $mode === 'create' ? 'Create' : 'Update' }}
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
