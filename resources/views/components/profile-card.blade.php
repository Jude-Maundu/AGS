<div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
    <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white font-bold">
        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
    </div>
    <div class="flex-1 min-w-0">
        <p class="text-sm font-medium text-gray-900 truncate">{{ auth()->user()->name }}</p>
        <p class="text-xs text-gray-600 truncate">{{ auth()->user()->email }}</p>
    </div>
</div>
