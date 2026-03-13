<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\Appointment;
use App\Models\JobCard;
use App\Models\Task;
use App\Models\PartCategory;
use App\Models\Part;
use App\Models\PartUsage;
use App\Models\Supplier;
use App\Models\TimeLog;
use App\Models\ServiceHistory;
use App\Models\Quote;
use App\Models\Invoice;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DashboardSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $adminRole = Role::create([
            'name' => 'admin',
            'description' => 'Administrator with full access',
            'permissions' => json_encode(['manage_users', 'manage_parts', 'manage_appointments', 'view_reports']),
        ]);

        $managerRole = Role::create([
            'name' => 'manager',
            'description' => 'Manager with operational control',
            'permissions' => json_encode(['manage_appointments', 'view_reports', 'manage_inventory']),
        ]);

        $secretaryRole = Role::create([
            'name' => 'secretary',
            'description' => 'Secretary handling customer interactions',
            'permissions' => json_encode(['manage_appointments', 'manage_invoices', 'manage_quotes']),
        ]);

        $serviceAdvisorRole = Role::create([
            'name' => 'service_advisor',
            'description' => 'Service advisor booking appointments',
            'permissions' => json_encode(['manage_appointments', 'view_quotes']),
        ]);

        $mechanicRole = Role::create([
            'name' => 'mechanic',
            'description' => 'Mechanic performing work',
            'permissions' => json_encode(['manage_job_cards', 'log_time', 'manage_tasks']),
        ]);

        $technicianRole = Role::create([
            'name' => 'technician',
            'description' => 'Technician performing work',
            'permissions' => json_encode(['manage_job_cards', 'log_time', 'manage_tasks']),
        ]);

        $cashierRole = Role::create([
            'name' => 'cashier',
            'description' => 'Cashier handling payments',
            'permissions' => json_encode(['manage_invoices', 'manage_payments']),
        ]);

        $customerRole = Role::create([
            'name' => 'customer',
            'description' => 'Customer viewing own information',
            'permissions' => json_encode(['view_own_vehicles', 'view_own_appointments']),
        ]);

        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@ags.local',
            'password' => bcrypt('password'),
            'phone' => '0712345678',
            'address' => 'Nairobi, Kenya',
            'role_id' => $adminRole->id,
            'is_active' => true,
        ]);

        // Create secretary user
        $secretary = User::create([
            'name' => 'Jane Secretary',
            'email' => 'secretary@ags.local',
            'password' => bcrypt('password'),
            'phone' => '0712345679',
            'address' => 'Nairobi, Kenya',
            'role_id' => $secretaryRole->id,
            'is_active' => true,
        ]);

        // Create mechanic users
        $mechanic1 = User::create([
            'name' => 'John Mechanic',
            'email' => 'mechanic1@ags.local',
            'password' => bcrypt('password'),
            'phone' => '0712345680',
            'address' => 'Nairobi, Kenya',
            'role_id' => $mechanicRole->id,
            'is_active' => true,
        ]);

        $mechanic2 = User::create([
            'name' => 'Peter Technician',
            'email' => 'mechanic2@ags.local',
            'password' => bcrypt('password'),
            'phone' => '0712345681',
            'address' => 'Nairobi, Kenya',
            'role_id' => $technicianRole->id,
            'is_active' => true,
        ]);

        // Create customer users with customers
        $customerUsers = [];
        for ($i = 1; $i <= 5; $i++) {
            $user = User::create([
                'name' => "Customer $i",
                'email' => "customer$i@example.com",
                'password' => bcrypt('password'),
                'phone' => "071234567$i",
                'address' => "Address $i, Nairobi",
                'role_id' => $customerRole->id,
                'is_active' => true,
            ]);

            $customer = Customer::create([
                'user_id' => $user->id,
                'driver_license' => 'DL' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'id_number' => str_pad($i, 8, '0', STR_PAD_LEFT),
                'emergency_contact' => '0711111111',
                'preferred_contact_method' => 'email',
                'newsletter_subscribed' => true,
            ]);

            $customerUsers[$i] = ['user' => $user, 'customer' => $customer];
        }

        // Create vehicles
        $vehicles = [];
        $makes = ['Toyota', 'Nissan', 'Honda', 'Mazda', 'Volkswagen'];
        $models = ['Corolla', 'Altima', 'Civic', 'CX-5', 'Golf'];

        $vehicleIndex = 0;
        foreach ($customerUsers as $customerData) {
            for ($j = 0; $j < 2; $j++) {
                $vehicle = Vehicle::create([
                    'registration_number' => 'KCC ' . str_pad($vehicleIndex + 1, 3, '0', STR_PAD_LEFT) . 'A',
                    'make' => $makes[$vehicleIndex % count($makes)],
                    'model' => $models[$vehicleIndex % count($models)],
                    'year' => 2020 + rand(0, 4),
                    'vin' => 'VIN' . str_pad($vehicleIndex + 1, 15, '0', STR_PAD_LEFT),
                    'engine_number' => 'EN' . str_pad($vehicleIndex + 1, 10, '0', STR_PAD_LEFT),
                    'mileage' => rand(5000, 150000),
                    'fuel_type' => ['Petrol', 'Diesel', 'Hybrid'][rand(0, 2)],
                    'transmission' => ['Manual', 'Automatic'][rand(0, 1)],
                    'color' => ['Black', 'White', 'Silver', 'Blue', 'Red'][rand(0, 4)],
                    'owner_id' => $customerData['user']->id,
                    'notes' => 'Vehicle in good condition',
                ]);

                $vehicles[] = $vehicle;
                $vehicleIndex++;
            }
        }

        // Create suppliers
        $suppliers = [];
        $supplierNames = ['AutoParts Ltd', 'Genuine Motors', 'Spare Parts Hub', 'Quality Auto Supply'];
        foreach ($supplierNames as $name) {
            $supplier = Supplier::create([
                'name' => $name,
                'contact_person' => 'Manager ' . $name,
                'email' => strtolower(str_replace(' ', '.', $name)) . '@supply.com',
                'phone' => '0712345600',
                'address' => 'Nairobi, Kenya',
                'tax_id' => 'TAX' . rand(100000, 999999),
                'payment_terms' => '30 days',
                'lead_time_days' => rand(3, 7),
                'notes' => 'Reliable supplier',
                'is_active' => true,
            ]);
            $suppliers[] = $supplier;
        }

        // Create part categories
        $engineCategory = PartCategory::create([
            'name' => 'Engine',
            'description' => 'Engine components',
        ]);

        $brakesCategory = PartCategory::create([
            'name' => 'Brakes',
            'description' => 'Brake system components',
        ]);

        $electricalCategory = PartCategory::create([
            'name' => 'Electrical',
            'description' => 'Electrical components',
        ]);

        // Create parts
        $parts = [];
        $partNames = [
            ['Oil Filter', $engineCategory->id, 450],
            ['Air Filter', $engineCategory->id, 300],
            ['Spark Plugs', $engineCategory->id, 200],
            ['Brake Pads', $brakesCategory->id, 3500],
            ['Brake Fluid', $brakesCategory->id, 500],
            ['Battery', $electricalCategory->id, 5000],
            ['Alternator', $electricalCategory->id, 8000],
        ];

        foreach ($partNames as [$name, $categoryId, $price]) {
            $part = Part::create([
                'part_number' => 'PART' . str_pad(count($parts) + 1, 6, '0', STR_PAD_LEFT),
                'name' => $name,
                'description' => $name . ' for general vehicles',
                'category_id' => $categoryId,
                'supplier_id' => $suppliers[array_rand($suppliers)]->id,
                'manufacturer' => 'Generic Manufacturer',
                'unit_price' => $price * 0.7,
                'selling_price' => $price,
                'tax_rate' => 16,
                'stock_quantity' => rand(5, 50),
                'minimum_stock' => 5,
                'maximum_stock' => 100,
                'reorder_point' => 10,
                'location' => 'Shelf A' . rand(1, 5),
                'is_active' => true,
            ]);
            $parts[] = $part;
        }

        // Create appointments
        for ($i = 0; $i < 15; $i++) {
            $appointmentDate = Carbon::now()->addDays(rand(-5, 20));
            $customer = $customerUsers[array_rand($customerUsers)];

            Appointment::create([
                'booking_number' => 'APT' . str_pad($i + 1, 6, '0', STR_PAD_LEFT),
                'customer_id' => $customer['customer']->id,
                'vehicle_id' => Vehicle::where('owner_id', $customer['user']->id)->inRandomOrder()->first()->id,
                'service_advisor_id' => $secretary->id,
                'appointment_date' => $appointmentDate,
                'appointment_time' => $appointmentDate->copy()->setTime(rand(8, 16), 0),
                'end_time' => $appointmentDate->copy()->setTime(rand(9, 17), 0),
                'status' => ['pending', 'confirmed', 'completed'][rand(0, 2)],
                'service_type' => ['Oil Change', 'Inspection', 'Repair', 'Service'][rand(0, 3)],
                'customer_notes' => 'Customer notes for appointment ' . ($i + 1),
                'admin_notes' => 'Admin notes',
                'reminder_sent' => true,
            ]);
        }

        // Create job cards with tasks
        for ($i = 0; $i < 10; $i++) {
            $appointment = Appointment::inRandomOrder()->first();
            $mechanic = rand(0, 1) ? $mechanic1 : $mechanic2;

            $startTime = Carbon::now()->subDays(rand(0, 5));
            $endTime = $startTime->clone()->addHours(rand(2, 8));

            $jobCard = JobCard::create([
                'job_number' => 'JC' . str_pad($i + 1, 6, '0', STR_PAD_LEFT),
                'appointment_id' => $appointment->id,
                'vehicle_id' => $appointment->vehicle_id,
                'technician_id' => $mechanic->id,
                'service_advisor_id' => $secretary->id,
                'customer_complaint' => 'Vehicle making strange noise',
                'technician_notes' => 'Issue resolved',
                'diagnosis' => 'Engine bearing problem',
                'start_time' => $startTime,
                'end_time' => $endTime,
                'total_hours' => round(($endTime->diffInMinutes($startTime) / 60), 2),
                'status' => ['open', 'in-progress', 'completed'][rand(0, 2)],
                'quality_check_status' => ['passed', 'pending'][rand(0, 1)],
            ]);

            // Create tasks for job card
            $taskStatuses = ['pending', 'completed', 'completed', 'pending'];
            for ($t = 0; $t < rand(2, 4); $t++) {
                Task::create([
                    'job_card_id' => $jobCard->id,
                    'description' => 'Task ' . ($t + 1) . ' for job ' . $jobCard->job_number,
                    'estimated_hours' => rand(1, 4),
                    'actual_hours' => rand(1, 5),
                    'skill_level_required' => ['beginner', 'intermediate', 'advanced'][rand(0, 2)],
                    'status' => $taskStatuses[$t % count($taskStatuses)],
                    'sort_order' => $t + 1,
                ]);
            }

            // Create time logs and calculate labour cost
            $billableHours = round(($endTime->diffInMinutes($startTime) / 60), 2);
            $laborCost = $billableHours * 500;
            
            TimeLog::create([
                'job_card_id' => $jobCard->id,
                'technician_id' => $mechanic->id,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'duration_minutes' => $endTime->diffInMinutes($startTime),
                'billable_hours' => $billableHours,
                'rate_per_hour' => 500,
                'total_cost' => $laborCost,
            ]);

            // Create part usages and calculate parts cost
            $partsCost = 0;
            $numPartsUsed = rand(2, 4);
            for ($p = 0; $p < $numPartsUsed; $p++) {
                $randomPart = $parts[array_rand($parts)];
                $quantity = rand(1, 3);
                $totalPrice = $randomPart->selling_price * $quantity;
                $partsCost += $totalPrice;
                
                PartUsage::create([
                    'job_card_id' => $jobCard->id,
                    'part_id' => $randomPart->id,
                    'quantity' => $quantity,
                    'unit_price_at_time' => $randomPart->selling_price,
                    'total_price' => $totalPrice,
                    'technician_id' => $mechanic->id,
                    'notes' => 'Used during service',
                ]);
            }

            // Create quotes based on actual costs
            $taxAmount = round((($laborCost + $partsCost) * 0.16), 2);
            $totalAmount = $laborCost + $partsCost + $taxAmount;

            $quote = Quote::create([
                'quote_number' => 'QT' . str_pad($i + 1, 6, '0', STR_PAD_LEFT),
                'customer_id' => $appointment->customer_id,
                'vehicle_id' => $appointment->vehicle_id,
                'appointment_id' => $appointment->id,
                'issue_description' => 'Vehicle maintenance needed',
                'diagnosis' => 'Regular service required',
                'labor_cost' => $laborCost,
                'parts_cost' => $partsCost,
                'tax_rate' => 16,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'valid_until' => Carbon::now()->addDays(7),
                'status' => ['draft', 'sent', 'approved'][rand(0, 2)],
                'created_by' => $secretary->id,
            ]);

            // Create invoices with calculated amounts
            $subtotal = $laborCost + $partsCost;
            $invoiceTaxAmount = round(($subtotal * 0.16), 2);
            $invoiceTotal = $subtotal + $invoiceTaxAmount;
            $paidAmount = rand(0, intval($invoiceTotal));

            $invoice = Invoice::create([
                'invoice_number' => 'INV' . str_pad($i + 1, 6, '0', STR_PAD_LEFT),
                'customer_id' => $appointment->customer_id,
                'vehicle_id' => $appointment->vehicle_id,
                'appointment_id' => $appointment->id,
                'job_card_id' => $jobCard->id,
                'quote_id' => $quote->id,
                'issue_date' => Carbon::now(),
                'due_date' => Carbon::now()->addDays(30),
                'subtotal' => $subtotal,
                'tax_rate' => 16,
                'tax_amount' => $invoiceTaxAmount,
                'total_amount' => $invoiceTotal,
                'paid_amount' => $paidAmount,
                'balance_due' => $invoiceTotal - $paidAmount,
                'status' => $paidAmount >= $invoiceTotal ? 'paid' : ($paidAmount > 0 ? 'partial' : 'sent'),
                'created_by' => $secretary->id,
            ]);

            // Create payments if invoice status is paid or partial
            if (in_array($invoice->status, ['paid', 'partial'])) {
                Payment::create([
                    'invoice_id' => $invoice->id,
                    'customer_id' => $appointment->customer_id,
                    'amount' => $invoice->paid_amount,
                    'payment_method' => ['cash', 'card', 'mpesa', 'bank_transfer'][rand(0, 3)],
                    'status' => 'completed',
                    'paid_at' => Carbon::now()->subDays(rand(0, 10)),
                    'received_by' => $secretary->id,
                ]);
            }

            // Create service history
            ServiceHistory::create([
                'vehicle_id' => $appointment->vehicle_id,
                'job_card_id' => $jobCard->id,
                'service_date' => Carbon::now(),
                'mileage_at_service' => rand(5000, 150000),
                'service_type' => 'General Service',
                'description' => 'Regular maintenance service',
                'technician_id' => $mechanic->id,
                'cost' => $invoice->total_amount,
                'next_service_due' => Carbon::now()->addMonths(6),
                'next_service_mileage' => rand(5000, 150000) + 5000,
            ]);
        }
    }
}
