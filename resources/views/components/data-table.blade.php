@props(['title', 'headers', 'rows', 'actions' => null])

<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-lg font-bold text-gray-900 mb-4">{{ $title }}</h2>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200">
                    @foreach($headers as $header)
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">
                            {{ $header }}
                        </th>
                    @endforeach
                    @if($actions)
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($rows as $row)
                    <tr class="hover:bg-gray-50 transition">
                        @foreach($row as $cell)
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ is_array($cell) ? ($cell['value'] ?? '') : $cell }}
                            </td>
                        @endforeach
                        @if($actions)
                            <td class="px-4 py-3 text-sm space-x-2">
                                {{ $actions($row) }}
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($headers) + ($actions ? 1 : 0) }}" class="px-4 py-8 text-center text-gray-500">
                            No data available
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
