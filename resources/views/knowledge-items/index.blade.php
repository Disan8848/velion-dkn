@vite(['resources/css/app.css', 'resources/js/app.js'])

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start sm:items-center justify-between gap-3">
            <h2 class="font-semibold text-lg sm:text-xl text-gray-800">
                Knowledge Items
            </h2>

            @if(auth()->user()->isConsultant() || auth()->user()->isAdmin())
                <a href="{{ route('knowledge-items.create') }}"
                    class="bg-green-600 text-white px-3 sm:px-4 py-2 rounded-md text-xs sm:text-sm hover:bg-green-700 transition whitespace-nowrap">
                    + Create Knowledge
                </a>
            @endif
        </div>
    </x-slot>

    {{-- Mobile-first spacing + filters toggle --}}
    <div class="p-3 sm:p-4 space-y-4 sm:space-y-6" x-data="{ ...knowledgeItems({{ json_encode($projects->map(fn($p) => ['id' => $p->id, 'name' => $p->name])->values()->all()) }}), showFilters: false }" x-init="window.knowledgeItemsData = $data; if(new URLSearchParams(window.location.search).get('status') === 'pending_review') { statusFilter = 'pending_review'; fetchItems(); }">

        <!-- Reject Knowledge Item Modal -->
        <div x-show="showRejectModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div @click.away="showRejectModal = false" class="bg-white rounded-lg shadow-xl w-full max-w-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">
                    Reject Knowledge Item
                </h3>

                <p class="text-sm text-gray-600 mb-2">
                    Please provide a reason for rejection (required).
                </p>

                <textarea x-model="rejectionReason"
                    class="w-full border rounded-md p-2 text-sm focus:ring-2 focus:ring-red-500 focus:border-red-500"
                    rows="4" placeholder="Reason for rejection..." required></textarea>

                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" @click="showRejectModal = false"
                        class="px-4 py-2 border rounded-md text-sm hover:bg-gray-100">
                        Cancel
                    </button>

                    <button type="button" @click="rejectItem()" :disabled="!rejectionReason"
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md text-sm disabled:opacity-50">
                        Reject
                    </button>
                </div>
            </div>
        </div>

        <!-- Pending Review Section for Knowledge Champions and Admins -->
        @if(auth()->user()->isKnowledgeChampion() || auth()->user()->isAdmin())
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-lg shadow-sm mb-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-3">
                    <svg class="w-6 h-6 text-yellow-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <h3 class="font-semibold text-yellow-800 text-base">Review Knowledge Items</h3>
                        <p class="text-sm text-yellow-700">
                            View and review items submitted for approval
                        </p>
                    </div>
                </div>
                <div class="flex gap-2">
                <button type="button" 
                        @click="statusFilter = 'pending_review'; fetchItems();" 
                        class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-md text-sm font-medium transition whitespace-nowrap">
                    View Pending Review
                </button>
                </div>
            </div>
        </div>
        @endif

        <!-- Browse Card -->
        <div class="bg-white rounded-lg shadow p-3 sm:p-4">
            <div class="flex items-center justify-between mb-2 sm:mb-3">
                <h3 class="font-medium text-gray-700 text-sm sm:text-base">Search and Browse</h3>

                {{-- Toggle browse only on mobile --}}
                <button type="button"
                    class="sm:hidden text-xs px-3 py-1.5 rounded-md border text-gray-700 hover:bg-gray-50"
                    @click="showFilters = !showFilters">
                    <span x-show="!showFilters">Show Browse</span>
                    <span x-show="showFilters">Hide Browse</span>
                </button>
            </div>

            {{-- Row 1: Keyword + Browse (always visible) --}}
            <div class="flex flex-col sm:flex-row gap-2">
                <input type="text" placeholder="Keyword..." x-model="keyword" @keyup.enter="fetchItems()"
                    class="border rounded-md px-3 py-2 text-sm h-9 sm:h-10 w-full focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">

                <button type="button" @click="fetchItems()" :disabled="loadingItems"
                    :class="loadingItems ? 'opacity-50 cursor-not-allowed' : 'hover:bg-yellow-600'"
                    class="bg-yellow-500 text-white rounded-md h-9 sm:h-10 px-4 text-sm transition w-full sm:w-auto">
                    <span x-show="!loadingItems">Search</span>
                    <span x-show="loadingItems" class="flex items-center justify-center gap-2">
                        <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        Searching...
                    </span>
                </button>
            </div>

            {{-- Row 2: Browse (collapsed on mobile) --}}
            <div class="mt-3 grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-6 gap-2 sm:gap-3"
                :class="showFilters ? 'block' : 'hidden sm:grid'">
                <select x-model="projectFilter" @change="fetchItems()"
                    class="border rounded-md px-3 py-2 text-sm h-9 sm:h-10 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                    :disabled="loadingFilters">
                    <option value="">All Projects</option>
                    <template x-for="project in projects" :key="project.id">
                        <option :value="project.id" x-text="project.name"></option>
                    </template>
                </select>


                <!-- <select x-model="clientFilter"
                    class="border rounded-md px-3 py-2 text-sm h-9 sm:h-10 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                    :disabled="loadingFilters">
                    <option value="">All Clients</option>
                    <template x-for="client in clients" :key="client.id">
                        <option :value="client.id" x-text="client.name"></option>
                    </template>
                </select> -->

                <select x-model="regionFilter" @change="fetchItems()"
                    class="border rounded-md px-3 py-2 text-sm h-9 sm:h-10 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                    :disabled="loadingFilters">
                    <option value="">All Regions</option>
                    <template x-for="region in regions" :key="region.id">
                        <option :value="region.id" x-text="region.name"></option>
                    </template>
                </select>

                <select x-model="statusFilter" @change="fetchItems()"
                    class="border rounded-md px-3 py-2 text-sm h-9 sm:h-10 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                    :disabled="loadingFilters">
                    <option value="">All Statuses</option>
                    <option value="pending_review">Pending Review</option>
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                    <option value="rejected">Rejected</option>
                    <option value="archived">Archived</option>
                </select>

                {{-- Optional: Clear on mobile (saves space vs always showing extra inputs) --}}
                <button type="button"
                    @click="keyword=''; projectFilter=''; clientFilter=''; regionFilter=''; statusFilter=''; dateFrom=''; dateTo=''; fetchItems();"
                    class="border rounded-md px-3 py-2 text-sm h-9 sm:h-10 text-gray-700 hover:bg-gray-50 lg:col-span-2">
                    Clear Browse
                </button>
            </div>
        </div>

        <!-- Loading State -->
        <div x-show="loadingItems" class="bg-white rounded-lg shadow p-8 sm:p-12 text-center">
            <svg class="animate-spin h-10 w-10 sm:h-12 sm:w-12 text-yellow-600 mx-auto mb-3 sm:mb-4" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
            </svg>
            <p class="text-gray-600 text-base sm:text-lg">Loading knowledge items...</p>
        </div>

        <!-- Empty State -->
        <div x-show="!loadingItems && items.length === 0" class="bg-white rounded-lg shadow p-8 sm:p-12 text-center">
            <svg class="w-12 h-12 sm:w-16 sm:h-16 text-gray-400 mx-auto mb-3 sm:mb-4" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-2">No Knowledge Items Found</h3>
            <p class="text-gray-600 mb-4 text-sm sm:text-base">
                @if(auth()->user()->isEmployee())
                    No published knowledge items available at the moment.
                @else
                    Try adjusting your search filters or create a new knowledge item.
                @endif
            </p>
            @if(auth()->user()->isConsultant() || auth()->user()->isAdmin())
                <a href="{{ route('knowledge-items.create') }}"
                    class="inline-block bg-green-600 text-white px-5 sm:px-6 py-2 rounded-md hover:bg-green-700 transition text-sm">
                    + Create Knowledge Item
                </a>
            @endif
        </div>

        <!-- Knowledge Cards -->
        <div x-show="!loadingItems && items.length > 0"
            class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-4">
            <template x-for="item in items" :key="item.id">
                <div
                    class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow p-3 sm:p-4 space-y-2 sm:space-y-3">

                    <!-- Title -->
                    <h3 class="font-semibold text-base sm:text-lg text-gray-800 line-clamp-2" x-text="item.title"></h3>

                    <!-- Summary -->
                    <p class="text-sm text-gray-600 line-clamp-2" x-text="item.summary"></p>

                    <!-- Meta -->
                    <div class="text-sm text-gray-600 space-y-1">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                            </svg>
                            <span class="truncate" x-text="item.project?.name ?? '-'"></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <span class="truncate" x-text="item.client?.name ?? '-'"></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="truncate" x-text="item.region_office?.name ?? '-'"></span>
                        </div>
                    </div>

                    <!-- Status Badge -->
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="inline-block px-3 py-1 text-xs rounded-full font-medium" :class="{
                                  'bg-gray-200 text-gray-700': item.status=='draft',
                                  'bg-yellow-200 text-yellow-800': item.status=='pending_review',
                                  'bg-green-200 text-green-800': item.status=='published'
                              }" x-text="item.status.replace('_',' ').toUpperCase()">
                        </span>

                        <span x-show="item.status=='published' && item.version"
                            class="inline-block px-3 py-1 text-xs rounded-full bg-blue-100 text-blue-800 font-medium">
                            v<span x-text="item.version"></span>
                        </span>
                    </div>

                    <!-- Tags -->
                    <div class="flex flex-wrap gap-1" x-show="item.tags && item.tags.length > 0">
                        <template x-for="tag in item.tags" :key="tag.id">
                            <span class="bg-blue-100 text-blue-700 px-2 py-1 text-xs rounded">
                                #<span x-text="tag.name"></span>
                            </span>
                        </template>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-wrap gap-2 pt-2 border-t">

                        <!-- View Button -->
                        <a x-show="item.status=='published'" :href="`/knowledge/${item.id}`"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1 rounded text-sm transition">
                            View
                        </a>


                        @if(auth()->user()->isConsultant())
                            <button x-show="item.status=='published'" @click="upgradeVersion(item.id)"
                                class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm transition">
                                New Version
                            </button>
                            <button x-show="item.status=='draft' && item.can_edit" @click="submitItem(item.id)"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm transition">
                                Submit for Review
                            </button>

                            <a x-show="item.status=='draft' && item.can_edit" :href="`/knowledge-items/${item.id}/edit`"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm transition">
                                Edit
                            </a>

                            <button x-show="item.status=='draft' && item.can_edit" @click="deleteItem(item.id)"
                                class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded text-sm transition">
                                Delete
                            </button>
                        @endif

                        @if(auth()->user()->isKnowledgeChampion() || auth()->user()->isAdmin())
                            <button x-show="item.status=='pending_review'" @click="approveItem(item.id)"
                                class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm transition">
                                Approve & Publish
                            </button>

                            <button x-show="item.status=='pending_review'" @click="openRejectModal(item.id)"
                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm transition">
                                Reject
                            </button>
                        @endif

                        @if(auth()->user()->isAdmin())
                            <button x-show="item.status=='draft'" @click="submitItem(item.id)"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm transition">
                                Submit
                            </button>

                            <a x-show="item.status=='draft' || item.status=='pending_review'"
                                :href="`/knowledge-items/${item.id}/edit`"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm transition">
                                Edit
                            </a>

                            <button x-show="item.status=='draft'" @click="deleteItem(item.id)"
                                class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded text-sm transition">
                                Delete
                            </button>
                        @endif
                    </div>
                </div>
            </template>
        </div>

        <!-- Pagination -->
        <template x-if="!loadingItems && pagination">
            <div class="flex flex-wrap justify-center gap-2 mt-4 sm:mt-6">
                <button type="button" @click="loadPage(pagination.prev_page_url)"
                    x-show="pagination && pagination.prev_page_url"
                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded transition text-sm">
                    Previous
                </button>

                <span class="px-4 py-2 bg-yellow-100 text-yellow-800 rounded font-medium text-sm">
                    Page <span x-text="pagination.current_page"></span>
                    of <span x-text="pagination.last_page"></span>
                </span>

                <button type="button" @click="loadPage(pagination.next_page_url)"
                    x-show="pagination && pagination.next_page_url"
                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded transition text-sm">
                    Next
                </button>
            </div>
        </template>


    </div>
</x-app-layout>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<script>
    axios.defaults.headers.common['X-CSRF-TOKEN'] = '{{ csrf_token() }}';

    function knowledgeItems(initialProjects = []) {
        return {
            showRejectModal: false,
            rejectingId: null,
            rejectionReason: '',
            items: [],
            projects: initialProjects,
            clients: [],
            regions: [],
            keyword: '',
            projectFilter: '',
            clientFilter: '',
            regionFilter: '',
            statusFilter: '',
            dateFrom: '',
            dateTo: '',
            loadingItems: true,
            loadingFilters: true,
            pagination: null,


            init() {
                axios.get('/api/filter-options')
                    .then(res => {
                        // Only update if we got data, otherwise keep initial projects
                        if (res.data.projects && res.data.projects.length > 0) {
                            this.projects = res.data.projects;
                        }
                        this.clients = res.data.clients;
                        this.regions = res.data.regions;
                    })
                    .catch(err => {
                        console.error('Error loading filters', err);
                        // Keep initial projects if API fails
                    })
                    .finally(() => this.loadingFilters = false);

                this.fetchItems();
            },

            fetchItems() {
                this.loadingItems = true;

                axios.get('/api/knowledge-items', {
                    params: {
                        keyword: this.keyword,
                        project_id: this.projectFilter,
                        client_id: this.clientFilter,
                        region_office_id: this.regionFilter,
                        status: this.statusFilter,
                        date_from: this.dateFrom,
                        date_to: this.dateTo,
                    }
                })
                    .then(res => {
                        if (res.data.data) {
                            this.items = res.data.data;
                            this.pagination = {
                                current_page: res.data.current_page,
                                last_page: res.data.last_page,
                                next_page_url: res.data.next_page_url,
                                prev_page_url: res.data.prev_page_url
                            };
                        } else {
                            this.items = res.data;
                        }
                    })
                    .catch(err => {
                        console.error('Error fetching items', err);
                        alert('Failed to load knowledge items. Please try again.');
                    })
                    .finally(() => this.loadingItems = false);
            },

            loadPage(url) {
                if (!url) return;
                this.loadingItems = true;

                axios.get(url)
                    .then(res => {
                        this.items = res.data.data;
                        this.pagination = {
                            current_page: res.data.current_page,
                            last_page: res.data.last_page,
                            next_page_url: res.data.next_page_url,
                            prev_page_url: res.data.prev_page_url
                        };
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    })
                    .finally(() => this.loadingItems = false);
            },

            submitItem(id) {
                if (!confirm('Submit this item for review by a Knowledge Champion?')) return;
                axios.post(`/knowledge-items/${id}/submit`)
                    .then(res => {
                        if (res.data.success) {
                            alert(res.data.message);
                            const index = this.items.findIndex(i => i.id === id);
                            if (index !== -1) {
                                this.items[index].status = res.data.item.status;
                                this.items[index].submitted_at = res.data.item.submitted_at;
                            }
                            // Refresh the items list
                            this.fetchItems();
                        } else {
                            alert(res.data.message || 'Error submitting item');
                        }
                    })
                    .catch(err => {
                        const errorMessage = err.response?.data?.message || 
                                            err.response?.data?.error || 
                                            'Error submitting item. Please try again.';
                        alert(errorMessage);
                        console.error('Submit error:', err);
                    });
            },

            deleteItem(id) {
                if (!confirm('Are you sure you want to delete this item?')) return;
                axios.delete(`/api/knowledge-items/${id}`)
                    .then(res => {
                        alert(res.data.message);
                        this.fetchItems();
                    })
                    .catch(err => {
                        alert('Error deleting item');
                        console.error(err);
                    });
            },

            approveItem(id) {
                if (!confirm('Approve and publish this knowledge item?')) return;

                fetch(`/knowledge-items/${id}/approve`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })

                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            window.location.reload(); // or update the UI dynamically
                        } else {
                            alert(data.message || 'Something went wrong');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        alert('Error publishing item');
                    });

            },

            openRejectModal(id) {
                this.rejectingId = id;
                this.rejectionReason = '';
                this.showRejectModal = true;
            },

            rejectItem() {
                fetch(`/knowledge-items/${this.rejectingId}/reject`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        rejection_reason: this.rejectionReason
                    })
                })
                    .then(() => window.location.reload());
            },
            upgradeVersion(itemId) {
                if (!confirm('Create a new version of this item?')) return;

                axios.post(`/knowledge-items/${itemId}/new-version`, {
                    _token: '{{ csrf_token() }}'
                })
                    .then(res => {
                        if (res.data.success) {
                            alert('New version created successfully!');
                            // Option 1: reload the page to update version list
                            window.location.reload();

                            // Option 2: dynamically update versions (more advanced)
                            //this.fetchItems(); // if your items list includes versions
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        alert('Failed to create new version.');
                    });
            }



        }
    }
</script>