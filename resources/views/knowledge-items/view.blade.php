<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('knowledge-items.indexView') }}" class="text-gray-600 hover:text-gray-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Knowledge Item') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6 px-4 sm:px-6 lg:px-8 space-y-6">
        
        {{-- Main Content Card --}}
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            
            {{-- Title Section --}}
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-2xl font-bold text-gray-900 leading-tight">
                    {{ $item->title }}
                </h2>
            </div>

            {{-- Metadata Section --}}
            @if($item->project || $item->creator || $item->published_at)
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 space-y-2">
                @if($item->project)
                <div class="flex items-start gap-2 text-sm">
                    <span class="text-gray-500 font-medium min-w-[80px]">Project:</span>
                    <span class="text-gray-900">{{ $item->project->name }}</span>
                </div>
                @endif

                @if($item->creator)
                <div class="flex items-start gap-2 text-sm">
                    <span class="text-gray-500 font-medium min-w-[80px]">Created by:</span>
                    <span class="text-gray-900">{{ $item->creator->name }}</span>
                </div>
                @endif

                @if($item->published_at)
                <div class="flex items-start gap-2 text-sm">
                    <span class="text-gray-500 font-medium min-w-[80px]">Published:</span>
                    <span class="text-gray-900">{{ $item->published_at->format('M d, Y') }}</span>
                </div>
                @endif
            </div>
            @endif

            {{-- Summary Section --}}
            @if($item->summary)
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-2">
                    Summary
                </h3>
                <p class="text-gray-700 leading-relaxed">
                    {{ $item->summary }}
                </p>
            </div>
            @endif

            {{-- Full Content Section --}}
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-3">
                    Full Content
                </h3>
                <div class="prose prose-sm max-w-none text-gray-800 leading-relaxed">
                    {!! nl2br(e($item->content)) !!}
                </div>
            </div>
{{-- Classification Section --}}
@if($item->project || $item->tags->count())
<div class="p-6 border-b border-gray-200 bg-gray-50">
    <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">
        Classification
    </h3>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

        {{-- Project --}}
        @if($item->project)
        <div class="flex items-start gap-3">
            <div class="p-2 bg-indigo-100 rounded-lg">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 7h18M3 12h18M3 17h18"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">
                    Project
                </p>
                <p class="text-sm font-medium text-gray-900">
                    {{ $item->project->name }}
                </p>
            </div>
        </div>
        @endif

        {{-- Tags --}}
        @if($item->tags->count())
        <div>
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-2">
                Tags
            </p>
            <div class="flex flex-wrap gap-2">
                @foreach($item->tags as $tag)
                    <span
                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                               bg-indigo-100 text-indigo-700">
                        #{{ $tag->name }}
                    </span>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</div>
@endif




            {{-- File Attachment Section --}}
            @if($item->file_path)
            <div class="p-6 bg-blue-50 border-b border-gray-200">
                <div class="flex items-center gap-3">
                    <svg class="w-8 h-8 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">
                            {{ basename($item->file_path) }}
                        </p>
                        <p class="text-xs text-gray-500">Attached file</p>
                    </div>
                    <a href="{{ Storage::url($item->file_path) }}" 
                       target="_blank"
                       class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded hover:bg-blue-700 transition flex-shrink-0">
                        Download
                    </a>
                </div>
            </div>
            @endif

            {{-- Feedback Section --}}
            <div class="p-6" 
                 x-data="{
                     feedbackGiven: {{ $feedback ? 'true' : 'false' }},
                     feedbackType: '{{ $feedback ?? '' }}',
                     isSubmitting: false,
                     errorMessage: '',
                     itemId: {{ $item->id }},
                     
                     async submitFeedback(type) {
                         this.isSubmitting = true;
                         this.errorMessage = '';

                         try {
                             const response = await axios.post(`/knowledge/${this.itemId}/feedback`, {
                                 type: type
                             });

                             if (response.data.success) {
                                 this.feedbackGiven = true;
                                 this.feedbackType = type;
                             }
                         } catch (error) {
                             console.error('Feedback submission error:', error);
                             this.errorMessage = error.response?.data?.message || 'Failed to submit feedback. Please try again.';
                         } finally {
                             this.isSubmitting = false;
                         }
                     }
                 }">
                
                <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">
                    Your Feedback
                </h3>

                {{-- Feedback Buttons (shown only if no feedback exists) --}}
                <div x-show="!feedbackGiven" class="flex flex-col sm:flex-row gap-3">
                    <button @click="submitFeedback('useful')"
                            :disabled="isSubmitting"
                            :class="isSubmitting ? 'opacity-50 cursor-not-allowed' : 'hover:bg-green-600'"
                            class="flex-1 px-4 py-3 bg-green-500 text-white font-medium rounded transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/>
                        </svg>
                        <span x-text="isSubmitting ? 'Submitting...' : 'Useful'"></span>
                    </button>

                    <button @click="submitFeedback('not_relevant')"
                            :disabled="isSubmitting"
                            :class="isSubmitting ? 'opacity-50 cursor-not-allowed' : 'hover:bg-red-600'"
                            class="flex-1 px-4 py-3 bg-red-500 text-white font-medium rounded transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14H5.236a2 2 0 01-1.789-2.894l3.5-7A2 2 0 018.736 3h4.018a2 2 0 01.485.06l3.76.94m-7 10v5a2 2 0 002 2h.096c.5 0 .905-.405.905-.904 0-.715.211-1.413.608-2.008L17 13V4m-7 10h2m5-10h2a2 2 0 012 2v6a2 2 0 01-2 2h-2.5"/>
                        </svg>
                        <span x-text="isSubmitting ? 'Submitting...' : 'Not Relevant'"></span>
                    </button>
                </div>

                {{-- Feedback Submitted Message --}}
                <div x-show="feedbackGiven" 
                     class="flex items-center gap-3 p-4 rounded"
                     :class="feedbackType === 'useful' ? 'bg-green-50 text-green-800' : 'bg-red-50 text-red-800'">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="font-medium">Feedback submitted</p>
                        <p class="text-sm" x-text="feedbackType === 'useful' ? 'You found this useful' : 'You marked this as not relevant'"></p>
                    </div>
                </div>

                {{-- Error Message --}}
                <div x-show="errorMessage" 
                     x-text="errorMessage"
                     class="mt-3 p-3 bg-red-50 text-red-700 text-sm rounded">
                </div>
            </div>

        </div>
    </div>
</x-app-layout>