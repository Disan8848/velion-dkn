<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-3xl text-slate-900 dark:text-white leading-tight">
                {{ __('Dashboard') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8 px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Welcome Message -->
        <div class="relative bg-gradient-to-br from-emerald-600 via-teal-600 to-cyan-600 overflow-hidden shadow-2xl rounded-2xl">
            <div class="absolute inset-0 bg-black/10"></div>
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
            <div class="relative p-8 md:p-10">
                <div class="flex flex-col md:flex-row md:items-center gap-6">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center shadow-lg">
                            <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-3xl font-bold text-white mb-2">Welcome to Velion DKN</h3>
                        <p class="text-emerald-50 text-lg">Hello, <span class="font-semibold">{{ auth()->user()->name }}</span>! Ready to explore knowledge?</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recommendations Section -->
        @if(auth()->user()->isConsultant())
            <div x-data="recommendations()" x-init="init()">
                <!-- Section Header -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-2xl font-bold text-slate-900 dark:text-white">Recommended for You</h3>
                        <p class="text-slate-500 dark:text-slate-400 mt-1 text-sm">Personalized knowledge items based on your profile</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center px-4 py-2 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-800 dark:text-emerald-300 text-sm font-semibold rounded-full border border-emerald-200 dark:border-emerald-800"
                            x-text="`${items.length} items`"></span>
                    </div>
                </div>

                <!-- Loading State -->
                <div x-show="loading" class="bg-white dark:bg-slate-800 overflow-hidden shadow-lg rounded-2xl p-12 text-center border border-slate-200 dark:border-slate-700">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-emerald-100 dark:bg-emerald-900/30 rounded-full mb-4">
                        <svg class="animate-spin h-8 w-8 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                    </div>
                    <p class="text-slate-600 dark:text-slate-400 font-medium">Loading recommendations...</p>
                </div>

                <!-- Empty State -->
                <div x-show="!loading && items.length === 0"
                    class="bg-white dark:bg-slate-800 overflow-hidden shadow-lg rounded-2xl p-12 text-center border border-slate-200 dark:border-slate-700">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-slate-100 dark:bg-slate-700 rounded-full mb-6">
                        <svg class="w-10 h-10 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M12 12h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-2">No Recommendations Yet</h4>
                    <p class="text-slate-500 dark:text-slate-400">Check back later for personalized knowledge items.</p>
                </div>

                <!-- Recommendations Grid -->
                <div x-show="!loading && items.length > 0" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <template x-for="item in items" :key="item.id">
                        <div
                            class="group bg-white dark:bg-slate-800 overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 rounded-2xl border border-slate-200 dark:border-slate-700 hover:border-emerald-300 dark:hover:border-emerald-700">
                            <div class="p-6 flex flex-col justify-between h-full">
                                <!-- Title -->
                                <div class="mb-4">
                                    <h4 class="text-lg font-bold text-slate-900 dark:text-white mb-3 line-clamp-2 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors" x-text="item.title"></h4>
                                    
                                    <!-- Summary -->
                                    <p class="text-sm text-slate-600 dark:text-slate-400 line-clamp-3 leading-relaxed" x-text="item.summary"></p>
                                </div>

                                <!-- Entities: Project, Author, Tags -->
                                <div class="flex flex-wrap gap-2 mb-5">
                                    <template x-if="item.project">
                                        <span class="inline-flex items-center gap-1.5 bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 px-3 py-1.5 rounded-lg text-xs font-medium">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                            </svg>
                                            <span x-text="item.project.name"></span>
                                        </span>
                                    </template>

                                    <template x-if="item.author">
                                        <span class="inline-flex items-center gap-1.5 bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 px-3 py-1.5 rounded-lg text-xs font-medium">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                            <span x-text="item.author.name"></span>
                                        </span>
                                    </template>

                                    <template x-if="item.tags && item.tags.length">
                                        <template x-for="tag in item.tags" :key="tag.id">
                                            <span class="inline-flex items-center bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 text-xs font-medium px-3 py-1.5 rounded-lg border border-emerald-200 dark:border-emerald-800"
                                                x-text="tag.name"></span>
                                        </template>
                                    </template>

                                    <template x-if="item.published_at">
                                        <span class="inline-flex items-center gap-1.5 bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 px-3 py-1.5 rounded-lg text-xs font-medium">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <span x-text="new Date(item.published_at).toLocaleDateString()"></span>
                                        </span>
                                    </template>
                                </div>

                                <!-- Feedback Status or View Button -->
                                <div x-show="item.feedbackGiven" class="flex items-center gap-3 p-4 rounded-xl border"
                                    :class="item.feedbackType === 'useful' 
                                        ? 'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-800 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800' 
                                        : 'bg-red-50 dark:bg-red-900/20 text-red-800 dark:text-red-300 border-red-200 dark:border-red-800'">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="text-sm font-semibold">
                                        <template x-if="item.feedbackType === 'useful'">Marked as useful</template>
                                        <template x-if="item.feedbackType === 'not_relevant'">Not relevant</template>
                                    </span>
                                </div>

                                <a x-show="!item.feedbackGiven" :href="`/knowledge/${item.id}`"
                                    class="mt-auto block w-full px-4 py-3 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-center font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-200 transform hover:scale-[1.02]">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        @endif

    </div>
</x-app-layout>

<script>
    function recommendations() {
        return {
            items: [],
            loading: true,

            init() {
                axios.get('/recommendations')
                    .then(res => {
                        console.log('Recommendations:', res.data);
                        this.items = res.data.map(i => ({
                            ...i,
                            feedbackGiven: i.feedback ? true : false,
                            feedbackType: i.feedback || null
                        }));
                    })
                    .catch(err => {
                        console.error('Error loading recommendations:', err);
                    })
                    .finally(() => {
                        this.loading = false;
                    });
            }
        }
    }
</script>
