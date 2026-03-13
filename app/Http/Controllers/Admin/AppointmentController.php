<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AppointmentController extends Controller
{
    public function index(): View
    {
        $appointments = Appointment::with(['customer', 'vehicle'])->paginate(15);
        return view('admin.appointments.index', compact('appointments'));
    }

    public function create(): View
    {
        $customers = Customer::all();
        $vehicles = Vehicle::all();
        return view('admin.appointments.create', compact('customers', 'vehicles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'appointment_date' => 'required|date|after:' . date('Y-m-d'),
            'appointment_time' => 'required|date_format:H:i',
            'service_type' => 'required|string|max:100',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'estimated_duration' => 'nullable|integer|min:15',
        ]);

        Appointment::create($validated);

        return redirect()->route('admin.appointments.index')->with('success', 'Appointment created successfully');
    }

    public function show(Appointment $appointment): View
    {
        $appointment->load('customer', 'vehicle', 'jobCard');
        return view('admin.appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment): View
    {
        $appointment->load('vehicle', 'customer');
        $customers = Customer::all();
        $vehicles = Vehicle::all();
        $vehicle = $appointment->vehicle;
        return view('admin.appointments.edit', compact('appointment', 'customers', 'vehicles', 'vehicle'));
    }

    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required|date_format:H:i',
            'service_type' => 'required|string|max:100',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'estimated_duration' => 'nullable|integer|min:15',
        ]);

        $appointment->update($validated);

        return redirect()->route('admin.appointments.index')->with('success', 'Appointment updated successfully');
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        $appointment->delete();
        return redirect()->route('admin.appointments.index')->with('success', 'Appointment deleted successfully');
    }
}
