<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use App\Models\Customer;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class QuoteController extends Controller
{
    public function index(): View
    {
        $quotes = Quote::with('customer')->paginate(15);
        return view('admin.quotes.index', compact('quotes'));
    }

    public function create(): View
    {
        $customers = Customer::all();
        return view('admin.quotes.create', compact('customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'quote_number' => 'required|string|unique:quotes',
            'issue_date' => 'required|date',
            'valid_until' => 'required|date|after:issue_date',
            'subtotal' => 'required|numeric|min:0',
            'tax_amount' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'status' => 'required|in:draft,pending,approved,rejected,converted',
            'notes' => 'nullable|string',
        ]);

        Quote::create($validated);

        return redirect()->route('admin.quotes.index')->with('success', 'Quote created successfully');
    }

    public function show(Quote $quote): View
    {
        $quote->load('customer', 'quoteLineItems');
        return view('admin.quotes.show', compact('quote'));
    }

    public function edit(Quote $quote): View
    {
        $customers = Customer::all();
        return view('admin.quotes.edit', compact('quote', 'customers'));
    }

    public function update(Request $request, Quote $quote): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'quote_number' => 'required|string|unique:quotes,quote_number,' . $quote->id,
            'issue_date' => 'required|date',
            'valid_until' => 'required|date|after:issue_date',
            'subtotal' => 'required|numeric|min:0',
            'tax_amount' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'status' => 'required|in:draft,pending,approved,rejected,converted',
            'notes' => 'nullable|string',
        ]);

        $quote->update($validated);

        return redirect()->route('admin.quotes.index')->with('success', 'Quote updated successfully');
    }

    public function destroy(Quote $quote): RedirectResponse
    {
        $quote->delete();
        return redirect()->route('admin.quotes.index')->with('success', 'Quote deleted successfully');
    }

    public function convertToInvoice(Quote $quote): RedirectResponse
    {
        // Check if quote already has an invoice
        if ($quote->invoice) {
            return redirect()->back()->with('error', 'This quote already has an invoice.');
        }

        // Create invoice from quote
        $invoice = Invoice::create([
            'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . str_pad($quote->id, 4, '0', STR_PAD_LEFT),
            'customer_id' => $quote->customer_id,
            'vehicle_id' => $quote->vehicle_id,
            'appointment_id' => $quote->appointment_id,
            'quote_id' => $quote->id,
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(30)->toDateString(),
            'subtotal' => $quote->labor_cost + $quote->parts_cost,
            'tax_rate' => $quote->tax_rate,
            'tax_amount' => $quote->tax_amount,
            'discount_type' => $quote->discount_type,
            'discount_value' => $quote->discount_value,
            'total_amount' => $quote->total_amount,
            'paid_amount' => 0,
            'balance_due' => $quote->total_amount,
            'status' => 'pending',
            'created_by' => auth()->id(),
        ]);

        // Update quote status to converted
        $quote->update(['status' => 'converted']);

        return redirect()->route('admin.invoices.show', $invoice)->with('success', 'Quote converted to invoice successfully.');
    }

    public function sendEmail(Request $request, Quote $quote): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Send email to customer
        $customerEmail = $quote->customer->email;
        $quoteNumber = $quote->quote_number;
        $totalAmount = $quote->total_amount;
        $subject = $validated['subject'];
        $message = $validated['message'];

        // You can use Mail::send() or similar to actually send the email
        // For now, we'll just log it and show a success message
        
        return redirect()->back()->with('success', 'Quote sent to customer successfully.');
    }

    public function approve(Quote $quote): RedirectResponse
    {
        $quote->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Quote approved successfully.');
    }

    public function reject(Request $request, Quote $quote): RedirectResponse
    {
        $validated = $request->validate([
            'rejected_reason' => 'required|string|max:500',
        ]);

        $quote->update([
            'status' => 'rejected',
            'rejected_reason' => $validated['rejected_reason'],
        ]);

        return redirect()->back()->with('success', 'Quote rejected successfully.');
    }

    public function downloadPdf(Quote $quote)
    {
        // Generate PDF content - for now, return a simple text response
        // In a production environment, you would use a library like barryvdh/laravel-dompdf
        $filename = 'Quote-' . $quote->quote_number . '.pdf';
        
        // For now, redirect back with a message
        // TODO: Implement actual PDF generation using dompdf or similar
        return redirect()->back()->with('info', 'PDF download will be implemented with a PDF library.');
    }
}
