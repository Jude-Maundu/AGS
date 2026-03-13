@props(['href', 'icon', 'label', 'current' => false])

<a href="{{ $href }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ $current ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-gray-50' }}">
    <i class="bi {{ $icon }}"></i>
    <span>{{ $label }}</span>
</a>
