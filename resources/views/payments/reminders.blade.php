@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('admin.invoices.show', $invoice) }}" class="text-blue-600 hover:text-blue-700 font-medium mb-4 inline-block">
                ← Back to Invoice
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Payment Reminders</h1>
            <p class="text-gray-600 mt-2">Invoice #{{ $invoice->invoice_number }} - {{ $invoice->customer->name }}</p>
        </div>

        <!-- Send Reminder Section -->
        @if(auth()->user()->role && in_array(auth()->user()->role->name, ['admin', 'manager', 'secretary', 'service_advisor', 'cashier']))
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-lg font-semibold text-gray-900 mb-6">Send New Reminder</h2>
            <form id="sendReminderForm" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="notification_type" class="block text-sm font-medium text-gray-700 mb-2">
                            Notification Type
                        </label>
                        <select id="notification_type" 
                                name="notification_type"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                required>
                            <option value="">Select Type</option>
                            <option value="sms">SMS Only</option>
                            <option value="email">Email Only</option>
                            <option value="both">SMS & Email</option>
                        </select>
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                            Customer Phone
                        </label>
                        <input type="text" 
                               id="phone" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50"
                               value="{{ $invoice->customer->phone }}"
                               readonly>
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        Customer Email
                    </label>
                    <input type="email" 
                           id="email" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50"
                           value="{{ $invoice->customer->email }}"
                           readonly>
                </div>

                <div>
                    <label for="custom_message" class="block text-sm font-medium text-gray-700 mb-2">
                        Custom Message (Optional)
                    </label>
                    <textarea id="custom_message" 
                              name="custom_message"
                              rows="4"
                              placeholder="Leave blank to use default message"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                              maxlength="500"></textarea>
                    <p class="text-sm text-gray-500 mt-2">Max 500 characters</p>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-sm text-blue-800">
                        <strong>Bill Amount:</strong> Ksh {{ number_format($invoice->balance_due, 2) }}<br>
                        <strong>Due Date:</strong> {{ $invoice->due_date->format('M d, Y') }}<br>
                        <strong>Status:</strong> <span class="px-2 py-1 rounded text-xs font-medium @if($invoice->status === 'paid') bg-green-100 text-green-700 @elseif($invoice->status === 'partial') bg-yellow-100 text-yellow-700 @else bg-red-100 text-red-700 @endif">{{ ucfirst($invoice->status) }}</span>
                    </p>
                </div>

                <button type="submit" 
                        class="w-full bg-blue-600 text-white font-semibold py-3 rounded-lg hover:bg-blue-700 transition duration-200">
                    Send Reminder
                </button>

                <div id="reminderStatus" class="hidden p-4 rounded-lg text-sm"></div>
            </form>
        </div>
        @endif

        <!-- Reminders History -->
        @if($reminders->count() > 0)
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b">
                <h2 class="text-lg font-semibold text-gray-900">Reminder History</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Sent By</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Date</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Type</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Read</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Details</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($reminders as $reminder)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $reminder->sentBy->name }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $reminder->sent_at->format('M d, Y H:i') }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-2 py-1 rounded-full text-xs font-medium @if($reminder->notification_type === 'sms') bg-green-100 text-green-800 @elseif($reminder->notification_type === 'email') bg-blue-100 text-blue-800 @else bg-purple-100 text-purple-800 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $reminder->notification_type)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-2 py-1 rounded-full text-xs font-medium @if($reminder->status === 'sent') bg-green-100 text-green-800 @elseif($reminder->status === 'failed') bg-red-100 text-red-800 @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($reminder->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @if($reminder->read_at)
                                    <span class="text-green-600 font-medium">✓ {{ $reminder->read_at->format('M d, H:i') }}</span>
                                @else
                                    <span class="text-gray-500">Not read</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <button type="button" 
                                        onclick="showDetails({{ $reminder->id }})"
                                        class="text-blue-600 hover:text-blue-700 hover:underline">
                                    View
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($reminders->hasPages())
            <div class="px-6 py-4 border-t">
                {{ $reminders->links() }}
            </div>
            @endif
        </div>
        @else
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <p class="text-gray-600 text-lg">No reminders sent yet</p>
        </div>
        @endif

        <!-- Reminder Details Modal -->
        <div id="detailsModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center p-4 z-50">
            <div class="bg-white rounded-lg max-w-md w-full p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Reminder Details</h3>
                <div id="detailsContent" class="space-y-3">
                    <!-- Content loaded via JavaScript -->
                </div>
                <button type="button" 
                        onclick="closeModal()"
                        class="mt-6 w-full bg-gray-300 text-gray-900 px-4 py-2 rounded-lg hover:bg-gray-400 transition">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('sendReminderForm');
    
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const btn = form.querySelector('button[type="submit"]');
        const originalText = btn.textContent;
        const statusDiv = document.getElementById('reminderStatus');
        
        btn.disabled = true;
        btn.textContent = 'Sending...';
        statusDiv.classList.remove('hidden');
        
        try {
            const response = await fetch('{{ route("payment.send-reminder", $invoice) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    notification_type: document.getElementById('notification_type').value,
                    custom_message: document.getElementById('custom_message').value
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                statusDiv.textContent = '✓ ' + data.message;
                statusDiv.className = 'p-4 rounded-lg text-sm bg-green-50 text-green-700';
                form.reset();
                
                // Reload page after 2 seconds
                setTimeout(() => location.reload(), 2000);
            } else {
                statusDiv.textContent = '✗ ' + data.message;
                statusDiv.className = 'p-4 rounded-lg text-sm bg-red-50 text-red-700';
            }
        } catch (error) {
            statusDiv.textContent = '✗ An error occurred: ' + error.message;
            statusDiv.className = 'p-4 rounded-lg text-sm bg-red-50 text-red-700';
        } finally {
            btn.disabled = false;
            btn.textContent = originalText;
        }
    });
});

function showDetails(reminderId) {
    const modal = document.getElementById('detailsModal');
    const detailsContent = document.getElementById('detailsContent');
    
    // Load reminder logs via AJAX or display basic info
    detailsContent.innerHTML = `
        <p class="text-gray-700"><strong>Reminder ID:</strong> ${reminderId}</p>
        <p class="text-gray-700"><strong>Status:</strong> Loading...</p>
    `;
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeModal() {
    const modal = document.getElementById('detailsModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
@endsection
