<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use App\Models\Role;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CustomerController extends Controller
{
    public function index(): View
    {
        $customers = Customer::with('user.role')->paginate(15);
        return view('admin.customers.index', compact('customers'));
    }

    public function create(): View
    {
        return view('admin.customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'driver_license' => 'nullable|string|unique:customers',
            'id_number' => 'nullable|string|unique:customers',
            'emergency_contact' => 'nullable|string|max:100',
            // Vehicle fields (optional)
            'registration_number' => 'nullable|string|unique:vehicles',
            'make' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'year' => 'nullable|integer|min:1900|max:' . date('Y') + 1,
            'vin' => 'nullable|string|unique:vehicles',
            'engine_number' => 'nullable|string',
            'fuel_type' => 'nullable|string',
            'transmission' => 'nullable|string',
            'color' => 'nullable|string|max:50',
            'mileage' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        // Get or create customer role
        $customerRole = Role::firstOrCreate(
            ['name' => 'customer'],
            ['description' => 'Customer viewing own information']
        );

        // Create user first
        $user = User::create([
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? null,
            'password' => bcrypt('password'), // Default password, user should reset
            'role_id' => $customerRole->id,
            'is_active' => true,
        ]);

        // Create customer linked to user
        $customer = Customer::create([
            'user_id' => $user->id,
            'driver_license' => $validated['driver_license'] ?? null,
            'id_number' => $validated['id_number'] ?? null,
            'emergency_contact' => $validated['emergency_contact'] ?? null,
        ]);

        // Create vehicle if vehicle details provided
        $vehicleCreated = false;
        if (!empty($validated['registration_number']) && !empty($validated['make']) && !empty($validated['model'])) {
            Vehicle::create([
                'registration_number' => $validated['registration_number'],
                'make' => $validated['make'],
                'model' => $validated['model'],
                'year' => $validated['year'] ?? null,
                'vin' => $validated['vin'] ?? null,
                'engine_number' => $validated['engine_number'] ?? null,
                'fuel_type' => $validated['fuel_type'] ?? null,
                'transmission' => $validated['transmission'] ?? null,
                'color' => $validated['color'] ?? null,
                'mileage' => $validated['mileage'] ?? 0,
                'notes' => $validated['notes'] ?? null,
                'owner_id' => $user->id,
            ]);
            $vehicleCreated = true;
        }

        $message = 'Customer created successfully';
        if ($vehicleCreated) {
            $message .= ' with vehicle';
        }
        $message .= '.';

        return redirect()->route('admin.customers.index')->with('success', $message);
    }

    public function show(Customer $customer): View
    {
        $customer->load('user', 'vehicles', 'appointments', 'invoices');
        return view('admin.customers.show', compact('customer'));
    }

    public function edit(Customer $customer): View
    {
        $customer->load('user');
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $customer->load('user');
        
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $customer->user->id,
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'driver_license' => 'nullable|string|unique:customers,driver_license,' . $customer->id,
            'id_number' => 'nullable|string|unique:customers,id_number,' . $customer->id,
            'emergency_contact' => 'nullable|string|max:100',
        ]);

        // Update user
        $customer->user->update([
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? null,
        ]);

        // Update customer
        $customer->update([
            'driver_license' => $validated['driver_license'] ?? null,
            'id_number' => $validated['id_number'] ?? null,
            'emergency_contact' => $validated['emergency_contact'] ?? null,
        ]);

        return redirect()->route('admin.customers.index')->with('success', 'Customer updated successfully');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();
        return redirect()->route('admin.customers.index')->with('success', 'Customer deleted successfully');
    }
}
