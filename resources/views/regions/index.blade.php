<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2 md:gap-0">
            <h2 class="font-semibold text-xl text-gray-800">
                Regions
            </h2>

            <div class="flex flex-col sm:flex-row gap-2 items-start sm:items-center mt-2 md:mt-0">
                <!-- Search Form -->
                <form method="GET" class="flex gap-2 flex-wrap w-full sm:w-auto">
                    <input
                        name="q"
                        value="{{ request('q') }}"
                        class="border rounded-md px-3 py-2 text-sm w-full sm:w-64"
                        placeholder="Search by region name..."
                    />
                    <button class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition">
                        Search
                    </button>
                    <a href="{{ route('regions.index') }}"
                       class="bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-sm hover:bg-gray-400 transition">
                        Clear
                    </a>
                </form>

                <!-- Add Region button -->
                <a href="{{ route('regions.create') }}"
                   class="bg-green-600 text-white px-4 py-2 rounded-md text-sm hover:bg-green-700 transition">
                   Add Region
                </a>
            </div>
        </div>
    </x-slot>

    <div class="p-4 space-y-4">

    <!-- Success message -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-sm min-w-[400px]">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left p-3">Region Name</th>
                        <th class="text-right p-3">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($regions as $region)
                        <tr class="border-t">
                            <td class="p-3 font-medium text-gray-900">{{ $region->name }}</td>
                            <td class="p-3 text-right">
                                <a
                                    href="{{ route('regions.edit', $region) }}"
                                    class="bg-gray-800 text-white px-3 py-1 rounded text-xs hover:bg-gray-900 transition"
                                >
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="p-6 text-center text-gray-600">
                                No regions found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $regions->links() }}
        </div>

    </div>
</x-app-layout>
