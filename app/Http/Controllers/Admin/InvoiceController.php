<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Customer;
use App\Models\JobCard;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class InvoiceController extends Controller
{
    public function index(): View
    {
        $invoices = Invoice::with(['customer', 'jobCard'])->paginate(15);
        return view('admin.invoices.index', compact('invoices'));
    }

    public function create(): View
    {
        $customers = Customer::all();
        $jobCards = JobCard::where('status', 'completed')->get();
        return view('admin.invoices.create', compact('customers', 'jobCards'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'job_card_id' => 'nullable|exists:job_cards,id',
            'invoice_number' => 'required|string|unique:invoices',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after:issue_date',
            'subtotal' => 'required|numeric|min:0',
            'tax_amount' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'balance_due' => 'required|numeric|min:0',
            'status' => 'required|in:draft,issued,partial,paid,overdue,cancelled',
            'notes' => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();

        Invoice::create($validated);

        return redirect()->route('admin.invoices.index')->with('success', 'Invoice created successfully');
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load('customer', 'jobCard', 'lineItems', 'payments');
        return view('admin.invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice): View
    {
        $customers = Customer::all();
        $jobCards = JobCard::all();
        return view('admin.invoices.edit', compact('invoice', 'customers', 'jobCards'));
    }

    public function update(Request $request, Invoice $invoice): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'job_card_id' => 'nullable|exists:job_cards,id',
            'invoice_number' => 'required|string|unique:invoices,invoice_number,' . $invoice->id,
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after:issue_date',
            'subtotal' => 'required|numeric|min:0',
            'tax_amount' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'balance_due' => 'required|numeric|min:0',
            'status' => 'required|in:draft,issued,partial,paid,overdue,cancelled',
            'notes' => 'nullable|string',
        ]);

        $invoice->update($validated);

        return redirect()->route('admin.invoices.index')->with('success', 'Invoice updated successfully');
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        $invoice->delete();
        return redirect()->route('admin.invoices.index')->with('success', 'Invoice deleted successfully');
    }
}
