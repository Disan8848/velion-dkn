<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">
                Audit Logs
            </h2>

            <form method="GET" class="flex gap-2">
                <input name="q" value="{{ request('q') }}" class="border rounded-md px-3 py-2 text-sm w-72"
                    placeholder="Search (item title / auditor / action / comment)..." />
                <button class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition">
                    Search
                </button>
            </form>
        </div>
    </x-slot>

    <div class="p-4 space-y-4">

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left p-3">Date</th>
                        <th class="text-left p-3">Knowledge Item</th>
                        <th class="text-left p-3">Action</th>
                        <th class="text-left p-3">Auditor</th>
                        <th class="text-left p-3">Actions</th>
                        <th class="text-left p-3">Comment</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($logs as $log)
                        <tr class="border-t align-top">
                            <td class="p-3 text-gray-600 whitespace-nowrap">
                                {{ $log->created_at?->format('Y-m-d H:i') }}
                            </td>

                            <td class="p-3">
                                <div class="font-medium text-gray-900">
                                    {{ $log->knowledgeItem?->title ?? '—' }}
                                </div>

                                @if($log->knowledgeItem)
                                    <a class="text-blue-600 underline text-xs"
                                        href="{{ route('knowledge.show', $log->knowledgeItem) }}">
                                        Open item
                                    </a>
                                @endif
                            </td>

                            <td class="p-3">
                                @php
                                    $badge = match ($log->action) {
                                        'approved' => 'bg-green-100 text-green-800',
                                        'rejected' => 'bg-red-100 text-red-800',
                                        'commented' => 'bg-gray-100 text-gray-800',
                                        default => 'bg-yellow-100 text-yellow-800'
                                    };
                                @endphp
                                <span class="px-2 py-1 rounded text-xs {{ $badge }}">
                                    {{ strtoupper($log->action) }}
                                </span>
                            </td>

                            <td class="p-3">
                                <div class="font-medium text-gray-900">
                                    {{ $log->auditor?->name ?? '—' }}
                                </div>
                                <div class="text-gray-500 text-xs">
                                    {{ $log->auditor?->email ?? '' }}
                                </div>
                            </td>

                            <td class="p-3 text-right">
                                @if($log->knowledgeItem)
                                    <a href="{{ route('knowledge.show', $log->knowledgeItem) }}"
                                        class="inline-flex items-center gap-1 bg-blue-600 text-white px-3 py-2 rounded-md text-xs hover:bg-blue-700 transition">
                                        View Knowledge Item
                                    </a>
                                @else
                                    <span class="text-gray-400 text-xs">N/A</span>
                                @endif
                            </td>


                            <td class="p-3 text-gray-700">
                                {{ $log->comment ?: '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="p-6 text-center text-gray-600" colspan="5">
                                No audit logs found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $logs->links() }}
        </div>

    </div>
</x-app-layout>