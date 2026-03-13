@props(['title', 'value', 'icon' => 'bi-graph-up', 'trend' => null, 'trendColor' => 'green', 'bgColor' => 'blue'])

<div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
    <div class="flex items-start justify-between">
        <div>
            <p class="text-gray-600 text-sm font-medium">{{ $title }}</p>
            <p class="text-2xl font-bold text-gray-900 mt-2">{{ $value }}</p>
            @if ($trend)
                <p class="text-sm mt-2">
                    <span class="text-{{ $trendColor }}-600">
                        <i class="bi bi-{{ $trend > 0 ? 'arrow-up' : 'arrow-down' }}"></i>
                        {{ abs($trend) }}%
                    </span>
                    <span class="text-gray-500">vs last month</span>
                </p>
            @endif
        </div>
        <div class="p-3 bg-{{ $bgColor }}-100 rounded-lg">
            <i class="bi {{ $icon }} text-{{ $bgColor }}-600 text-2xl"></i>
        </div>
    </div>
</div>
