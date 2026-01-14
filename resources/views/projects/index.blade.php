<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2 md:gap-0">
            <h2 class="font-semibold text-xl text-gray-800">
                Projects / Clients
            </h2>

            <div class="flex flex-col sm:flex-row gap-2 items-start sm:items-center mt-2 md:mt-0">
                <!-- Search Form -->
                <form method="GET" class="flex gap-2 flex-wrap w-full sm:w-auto">
                    <input
                        name="q"
                        value="{{ request('q') }}"
                        class="border rounded-md px-3 py-2 text-sm w-full sm:w-64"
                        placeholder="Search by name or code..."
                    />
                    <button class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition">
                        Search
                    </button>
                    <a href="{{ route('projects.index') }}"
                       class="bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-sm hover:bg-gray-400 transition">
                       Clear
                    </a>
                </form>

                <!-- Add Project button -->
                <a href="{{ route('projects.create') }}"
                   class="bg-green-600 text-white px-4 py-2 rounded-md text-sm hover:bg-green-700 transition">
                   Add Project
                </a>
            </div>
        </div>
    </x-slot>

    <div class="p-4 space-y-4">

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-sm min-w-[600px]">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left p-3">Project / Client</th>
                        <th class="text-left p-3">Code</th>
                        <th class="text-left p-3">Region</th>
                        <th class="text-left p-3">Start Date</th>
                        <th class="text-left p-3">Status</th>
                        <th class="text-right p-3">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($projects as $project)
                        <tr class="border-t">
                            <td class="p-3 font-medium text-gray-900">{{ $project->name }}</td>
                            <td class="p-3">{{ $project->code ?? '—' }}</td>
                            <td class="p-3">{{ $project->regionOffice?->name ?? '—' }}</td>
                            <td class="p-3">
                                {{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('d M, Y') : '—' }}
                            </td>
                            <td class="p-3">
                                @php
                                    $statusColors = [
                                        'active' => 'bg-green-100 text-green-800',
                                        'inactive' => 'bg-red-100 text-red-800',
                                        'on_hold' => 'bg-yellow-100 text-yellow-800',
                                        'planning' => 'bg-blue-100 text-blue-800',
                                        'development' => 'bg-purple-100 text-purple-800',
                                    ];
                                @endphp
                                <span class="px-2 py-1 text-xs rounded {{ $statusColors[strtolower($project->status)] ?? 'bg-gray-100' }}">
                                    {{ strtoupper(str_replace('_',' ', $project->status)) }}
                                </span>
                            </td>
                            <td class="p-3 text-right">
                                <a href="{{ route('projects.edit', $project) }}"
                                   class="bg-gray-800 text-white px-3 py-1 rounded text-xs hover:bg-gray-900 transition">
                                   Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-600">
                                No projects found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $projects->links() }}
        </div>

    </div>
</x-app-layout>
