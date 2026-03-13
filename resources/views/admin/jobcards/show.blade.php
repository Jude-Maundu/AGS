@extends('layouts.dashboard')
@section('title', 'Job Card Details - AGS')
@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $jobCard->job_card_number }}</h1>
            <p class="text-gray-600">{{ $jobCard->vehicle->registration_number }}</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.jobcards.edit', $jobCard) }}" class="px-6 py-3 bg-yellow-600 text-white rounded-lg font-medium hover:bg-yellow-700">
                Edit
            </a>
            <a href="{{ route('admin.jobcards.index') }}" class="px-6 py-3 bg-gray-300 text-gray-800 rounded-lg font-medium hover:bg-gray-400">
                Back
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Job Details</h2>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Status</p>
                            <p class="text-lg font-medium">
                                <span class="px-3 py-1 {{ $jobCard->status == 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} rounded-full">
                                    {{ ucfirst(str_replace('-', ' ', $jobCard->status)) }}
                                </span>
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Priority</p>
                            <p class="text-lg font-medium">
                                <span class="px-3 py-1 {{ $jobCard->priority == 'urgent' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }} rounded-full">
                                    {{ ucfirst($jobCard->priority) }}
                                </span>
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Estimated Hours</p>
                            <p class="text-lg font-medium text-gray-900">{{ $jobCard->estimated_hours ?? 'N/A' }} hrs</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Actual Hours</p>
                            <p class="text-lg font-medium text-gray-900">{{ $jobCard->actual_hours ?? 'N/A' }} hrs</p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-sm text-gray-600">Description</p>
                            <p class="text-lg font-medium text-gray-900">{{ $jobCard->description }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Services/Tasks During Service</h2>
                <div class="space-y-3">
                    @forelse($jobCard->tasks as $task)
                    <div class="flex items-start gap-3 p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ 
                                    $task->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                    ($task->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')
                                }}">
                                    {{ ucfirst($task->status) }}
                                </span>
                            </div>
                            <p class="font-medium text-gray-900">{{ $task->description }}</p>
                            <div class="flex gap-6 mt-2 text-sm text-gray-600">
                                <span><strong>Estimated:</strong> {{ $task->estimated_hours }} hrs</span>
                                <span><strong>Actual:</strong> {{ $task->actual_hours }} hrs</span>
                                <span><strong>Skill Level:</strong> {{ ucfirst($task->skill_level_required) }}</span>
                            </div>
                        </div>
                        <div class="flex-shrink-0">
                            @if($task->status !== 'completed')
                            <form action="{{ route('admin.tasks.update', $task) }}" method="POST" style="display:inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="text-green-600 hover:text-green-800 font-medium text-sm" title="Mark as Done">
                                    ✓ Mark Done
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-500 text-center py-4">No tasks/services recorded</p>
                    @endforelse
                </div>
            </div>

            <!-- Parts Used -->
            @if($jobCard->partUsages->count() > 0)
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Parts Used During Service</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-gray-800">Part</th>
                                <th class="px-4 py-3 text-center font-semibold text-gray-800">Qty</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-800">Unit Price</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-800">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jobCard->partUsages as $usage)
                            <tr class="border-b">
                                <td class="px-4 py-3 text-gray-900">{{ $usage->part->name }}</td>
                                <td class="px-4 py-3 text-center text-gray-600">{{ $usage->quantity }}</td>
                                <td class="px-4 py-3 text-right text-gray-600">Ksh {{ number_format($usage->unit_price_at_time, 2) }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-gray-900">Ksh {{ number_format($usage->total_price, 2) }}</td>
                            </tr>
                            @endforeach
                            <tr class="bg-gray-50 font-semibold">
                                <td colspan="3" class="px-4 py-3 text-right text-gray-900">Total Parts Cost:</td>
                                <td class="px-4 py-3 text-right text-gray-900">Ksh {{ number_format($jobCard->partUsages->sum('total_price'), 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>
            <h2 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h2>
            <div class="space-y-3">
                <form action="{{ route('admin.jobcards.destroy', $jobCard) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2 text-center bg-red-600 text-white rounded-lg font-medium hover:bg-red-700">
                        Delete Job Card
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
