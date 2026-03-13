@props(['title'])

<div class="mt-6">
    <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ $title }}</p>
    <div class="mt-3 space-y-2">
        {{ $slot }}
    </div>
</div>
