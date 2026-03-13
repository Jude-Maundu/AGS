<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class VehicleController extends Controller
{
    public function index(): View
    {
        $vehicles = Vehicle::with('customer')->paginate(15);
        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function create(): View
    {
        $customers = Customer::all();
        return view('admin.vehicles.create', compact('customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'registration_number' => 'required|string|unique:vehicles',
            'make' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'year' => 'required|integer|min:1900|max:' . date('Y') + 1,
            'vin' => 'nullable|string|unique:vehicles',
            'engine_number' => 'nullable|string',
            'fuel_type' => 'nullable|string',
            'transmission' => 'nullable|string',
            'color' => 'nullable|string|max:50',
            'mileage' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        // Convert customer_id to owner_id (get the customer's user_id)
        $customer = Customer::findOrFail($validated['customer_id']);
        $validated['owner_id'] = $customer->user_id;
        unset($validated['customer_id']);

        Vehicle::create($validated);

        return redirect()->route('admin.vehicles.index')->with('success', 'Vehicle added successfully');
    }

    public function show(Vehicle $vehicle): View
    {
        $vehicle->load('customer', 'appointments', 'jobCards');
        return view('admin.vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle): View
    {
        $customers = Customer::all();
        return view('admin.vehicles.edit', compact('vehicle', 'customers'));
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'registration_number' => 'required|string|unique:vehicles,registration_number,' . $vehicle->id,
            'make' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'year' => 'required|integer|min:1900|max:' . date('Y') + 1,
            'vin' => 'nullable|string|unique:vehicles,vin,' . $vehicle->id,
            'engine_number' => 'nullable|string',
            'fuel_type' => 'nullable|string',
            'transmission' => 'nullable|string',
            'color' => 'nullable|string|max:50',
            'mileage' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        // Convert customer_id to owner_id (get the customer's user_id)
        $customer = Customer::findOrFail($validated['customer_id']);
        $validated['owner_id'] = $customer->user_id;
        unset($validated['customer_id']);

        $vehicle->update($validated);

        return redirect()->route('admin.vehicles.index')->with('success', 'Vehicle updated successfully');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        $vehicle->delete();
        return redirect()->route('admin.vehicles.index')->with('success', 'Vehicle deleted successfully');
    }
}
