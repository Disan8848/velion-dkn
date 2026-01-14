<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 sm:gap-3">
            <a href="{{ route('knowledge-items.indexView') }}" class="text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-200 transition-colors p-1 -ml-1">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-bold text-lg sm:text-xl md:text-2xl text-slate-900 dark:text-white">
                Submit Knowledge Item
            </h2>
        </div>
    </x-slot>

    <div class="py-4 px-3 sm:py-6 sm:px-4 md:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 sm:mb-6 p-3 sm:p-4 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 rounded-lg">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-medium text-sm sm:text-base">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <div class="max-w-4xl mx-auto">
            <div class="bg-white dark:bg-slate-800 shadow-xl rounded-xl sm:rounded-2xl border border-slate-200 dark:border-slate-700 overflow-hidden">
                <form action="{{ route('knowledge-items.store') }}" method="POST" enctype="multipart/form-data" class="divide-y divide-slate-200 dark:divide-slate-700">
                    @csrf

                    <!-- Title Section -->
                    <div class="p-4 sm:p-5 md:p-6 space-y-2">
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white">
                            Title <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="title" 
                               value="{{ old('title') }}" 
                               class="w-full h-12 sm:h-11 px-4 text-base sm:text-sm border border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors"
                               placeholder="Enter knowledge item title"
                               required>
                        @error('title')
                            <p class="text-xs sm:text-sm text-red-600 dark:text-red-400 flex items-center gap-1 mt-1">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Summary Section -->
                    <div class="p-4 sm:p-5 md:p-6 space-y-2">
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white">
                            Summary
                        </label>
                        <textarea name="summary" 
                                  rows="3"
                                  class="w-full px-4 py-3 text-base sm:text-sm border border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors resize-none"
                                  placeholder="Provide a brief summary of the knowledge item">{{ old('summary') }}</textarea>
                    </div>

                    <!-- Content Section -->
                    <div class="p-4 sm:p-5 md:p-6 space-y-2">
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white">
                            Content
                        </label>
                        <textarea name="content" 
                                  rows="6"
                                  class="w-full px-4 py-3 text-base sm:text-sm border border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors resize-y"
                                  placeholder="Enter detailed content...">{{ old('content') }}</textarea>
                    </div>

                    <!-- Project Section -->
                    <div class="p-4 sm:p-5 md:p-6 space-y-2">
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white">
                            Project <span class="text-red-500">*</span>
                        </label>
                        <select name="project_id" 
                                class="w-full h-12 sm:h-11 px-4 text-base sm:text-sm border border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors"
                                required>
                            <option value="">-- Select Project --</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ old('project_id') == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('project_id')
                            <p class="text-xs sm:text-sm text-red-600 dark:text-red-400 flex items-center gap-1 mt-1">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Tags Section -->
                    <div class="p-4 sm:p-5 md:p-6 space-y-3">
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white">
                            Tags
                        </label>
                        <div class="flex flex-wrap gap-2 sm:gap-3">
                            @foreach($tags as $tag)
                                <label class="inline-flex items-center gap-2 px-3 py-2 sm:px-4 bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 rounded-lg cursor-pointer hover:bg-slate-200 dark:hover:bg-slate-600 transition-colors touch-manipulation">
                                    <input type="checkbox" 
                                           name="tags[]" 
                                           value="{{ $tag->id }}" 
                                           class="w-4 h-4 text-emerald-600 border-slate-300 rounded focus:ring-emerald-500 dark:bg-slate-600 dark:border-slate-500"
                                           {{ is_array(old('tags')) && in_array($tag->id, old('tags')) ? 'checked' : '' }}>
                                    <span class="text-xs sm:text-sm font-medium whitespace-nowrap">{{ $tag->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- File Upload Section -->
                    <div class="p-4 sm:p-5 md:p-6 space-y-2">
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white">
                            Upload File <span class="text-slate-500 dark:text-slate-400 font-normal text-xs">(optional)</span>
                        </label>
                        <div class="flex items-center justify-center w-full">
                            <label class="flex flex-col items-center justify-center w-full h-28 sm:h-32 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-lg cursor-pointer bg-slate-50 dark:bg-slate-700/50 active:bg-slate-100 dark:active:bg-slate-700 transition-colors touch-manipulation">
                                <div class="flex flex-col items-center justify-center pt-4 pb-4 sm:pt-5 sm:pb-6 px-4">
                                    <svg class="w-8 h-8 sm:w-10 sm:h-10 mb-2 sm:mb-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                    </svg>
                                    <p class="mb-1 sm:mb-2 text-xs sm:text-sm text-slate-500 dark:text-slate-400 text-center">
                                        <span class="font-semibold">Tap to upload</span>
                                    </p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 text-center">PDF, DOC, DOCX, or other documents</p>
                                </div>
                                <input type="file" name="file" class="hidden" />
                            </label>
                        </div>
                        @error('file')
                            <p class="text-xs sm:text-sm text-red-600 dark:text-red-400 flex items-center gap-1 mt-1">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Submit Section -->
                    <div class="p-4 sm:p-5 md:p-6 bg-slate-50 dark:bg-slate-900/50 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-3 sm:gap-4">
                        <a href="{{ route('knowledge-items.indexView') }}" 
                           class="w-full sm:w-auto px-5 py-3 sm:py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg active:bg-slate-50 dark:active:bg-slate-700 transition-colors text-center touch-manipulation">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="w-full sm:w-auto px-6 py-3 sm:py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 active:from-emerald-800 active:to-teal-800 text-white text-sm font-semibold rounded-lg shadow-md hover:shadow-lg transition-all duration-200 touch-manipulation">
                            Submit Knowledge Item
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
