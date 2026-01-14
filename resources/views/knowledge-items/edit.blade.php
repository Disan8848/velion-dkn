<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('knowledge-items.indexView') }}" class="text-gray-600 hover:text-gray-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800">
                Edit Knowledge Item (v{{ $item->version }})
            </h2>
        </div>
    </x-slot>

    <form method="POST"
          action="{{ route('knowledge-items.update', $item->id) }}"
          enctype="multipart/form-data"
          class="py-6 px-4 sm:px-6 lg:px-8 space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white shadow-sm rounded-lg overflow-hidden">

            {{-- Title --}}
            <div class="p-6 border-b">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Title
                </label>
                <input type="text"
                       name="title"
                       value="{{ old('title', $item->title) }}"
                       class="w-full border-gray-300 rounded focus:ring-indigo-500 focus:border-indigo-500"
                       required>
            </div>

            {{-- Metadata --}}
            <div class="px-6 py-4 bg-gray-50 border-b space-y-2 text-sm">
                <div><strong>Project:</strong> {{ $item->project?->name ?? '-' }}</div>
                <div><strong>Status:</strong> {{ ucfirst($item->status) }}</div>
                <div><strong>Version:</strong> {{ $item->version }}</div>
            </div>

            {{-- Summary --}}
            <div class="p-6 border-b">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Summary
                </label>
                <textarea name="summary"
                          rows="2"
                          class="w-full border-gray-300 rounded focus:ring-indigo-500 focus:border-indigo-500"
                          required>{{ old('summary', $item->summary) }}</textarea>
            </div>

            {{-- Content --}}
            <div class="p-6 border-b">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Full Content
                </label>
                <textarea name="content"
                          rows="4"
                          class="w-full border-gray-300 rounded focus:ring-indigo-500 focus:border-indigo-500">{{ old('content', $item->content) }}</textarea>
            </div>
            {{-- Project & Tags --}}
<div class="p-6 border-b bg-gray-50 space-y-6">

    <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">
        Classification
    </h3>

    {{-- Project --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
                    Project
                </label>
        <select name="project_id"
            @disabled(!in_array($item->status, ['draft','rejected']))
            class="mt-1 w-full rounded-md border-gray-300
                   focus:border-indigo-500 focus:ring-indigo-500">
            
            <option value="">— Select Project —</option>
            @foreach($projects as $project)
                <option value="{{ $project->id }}"
                    {{ $item->project_id == $project->id ? 'selected' : '' }}>
                    {{ $project->name }}
                </option>
            @endforeach
        </select>

        <p class="text-xs text-gray-500 mt-1">
            Project can only be changed in Draft or Rejected state
        </p>
    </div>

    {{-- Tags --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
                    Tags
                </label>
        <div class="flex flex-wrap gap-2 mt-2">
            @foreach($tags as $tag)
                <label class="flex items-center gap-2 px-3 py-1 rounded-md
                              border border-gray-300 cursor-pointer
                              {{ $item->tags->contains($tag->id) ? 'bg-indigo-100 text-indigo-800' : 'bg-white text-gray-700' }}">
                    <input type="checkbox" 
                           name="tags[]" 
                           value="{{ $tag->id }}" 
                           class="form-checkbox h-4 w-4"
                           {{ $item->tags->contains($tag->id) ? 'checked' : '' }}>
                    <span class="text-sm">{{ $tag->name }}</span>
                </label>
            @endforeach
        </div>

        <p class="text-xs text-gray-500 mt-1">
            Select one or more tags
        </p>
    </div>

</div>



            {{-- File --}}
            <div class="p-6 border-b bg-blue-50">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Replace Attachment (optional)
                </label>

                @if($item->file_path)
                    <p class="text-sm text-gray-600 mb-2">
                        Current file: <strong>{{ basename($item->file_path) }}</strong>
                    </p>
                @endif

                <input type="file" name="file">
            </div>

            {{-- Actions --}}
            <div class="p-6 flex justify-end gap-3 bg-gray-50">
                <button type="submit" name="action" value="draft"
                        class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                    Save Draft
                </button>

                <button type="submit" name="action" value="submit"
                        class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded">
                    Submit for Review
                </button>
            </div>

        </div>
    </form>
</x-app-layout>
