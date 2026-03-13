<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Appointment;
use App\Models\JobCard;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Part;
use App\Models\Customer;
use App\Models\Quote;
use App\Models\Task;
use App\Models\ActivityLog;
use App\Models\Supplier;
use App\Models\PartCategory;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = $this->getStats();
        $recentActivities = $this->getRecentActivities();
        $topMetrics = $this->getTopMetrics();
        $charts = $this->getChartData();

        return view('dashboards.admin.index', compact('stats', 'recentActivities', 'topMetrics', 'charts'));
    }

    public function resetData(): RedirectResponse
    {
        // Delete all application data while keeping admin user
        try {
            // Disable foreign key checks to allow truncation
            DB::statement('SET FOREIGN_KEY_CHECKS=0');

            // Delete in order of foreign key dependencies
            DB::table('payment_reminder_logs')->truncate();
            DB::table('payment_reminders')->truncate();
            DB::table('service_histories')->truncate();
            DB::table('time_logs')->truncate();
            DB::table('part_usages')->truncate();
            DB::table('invoice_line_items')->truncate();
            DB::table('invoices')->truncate();
            DB::table('quote_line_items')->truncate();
            DB::table('quotes')->truncate();
            DB::table('payments')->truncate();
            DB::table('tasks')->truncate();
            DB::table('inspections')->truncate();
            DB::table('job_cards')->truncate();
            DB::table('appointments')->truncate();
            DB::table('vehicles')->truncate();
            DB::table('customers')->truncate();
            DB::table('purchase_orders')->truncate();
            DB::table('parts')->truncate();
            DB::table('activity_logs')->truncate();
            DB::table('suppliers')->truncate();
            DB::table('part_categories')->truncate();

            // Delete all users except the current admin
            User::where('id', '!=', auth()->id())->delete();

            // Re-enable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=1');

            return redirect()->route('admin.dashboard')->with('success', 'All data has been reset successfully. Admin user preserved.');
        } catch (\Exception $e) {
            // Re-enable foreign key checks even if there's an error
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
            return redirect()->route('admin.dashboard')->with('error', 'Error resetting data: ' . $e->getMessage());
        }
    }

    private function getStats(): array
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        $thisYear = Carbon::now()->startOfYear();

        return [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'total_vehicles' => Vehicle::count(),
            'total_appointments' => Appointment::count(),
            'appointments_today' => Appointment::whereDate('appointment_date', $today)->count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'active_job_cards' => JobCard::whereIn('status', ['open', 'in-progress', 'waiting-parts'])->count(),
            'completed_job_cards' => JobCard::where('status', 'completed')->count(),
            'total_revenue' => Invoice::where('status', 'paid')->sum('total_amount'),
            'pending_payments' => Invoice::whereIn('status', ['partial', 'overdue'])->sum('balance_due'),
            'this_month_revenue' => Invoice::where('status', 'paid')
                ->whereBetween('issue_date', [$thisMonth, $thisMonth->copy()->endOfMonth()])
                ->sum('total_amount'),
            'this_month_invoices' => Invoice::whereBetween('issue_date', [$thisMonth, $thisMonth->copy()->endOfMonth()])->count(),
            'low_stock_parts' => Part::whereColumn('stock_quantity', '<=', 'minimum_stock')->count(),
            'total_parts' => Part::count(),
        ];
    }

    private function getRecentActivities(): array
    {
        return [
            'recent_invoices' => Invoice::with('customer.user', 'vehicle')
                ->latest()
                ->limit(5)
                ->get(),
            'recent_job_cards' => JobCard::with('vehicle', 'technician', 'appointment')
                ->latest()
                ->limit(5)
                ->get(),
            'recent_appointments' => Appointment::with('customer.user', 'vehicle')
                ->latest()
                ->limit(5)
                ->get(),
        ];
    }

    private function getTopMetrics(): array
    {
        $thisMonth = Carbon::now()->startOfMonth();

        return [
            'top_technicians' => User::whereHas('jobCardsAsTechnician', function ($q) {
                $q->where('status', 'completed')
                    ->whereBetween('end_time', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
            })
                ->withCount(['jobCardsAsTechnician' => function ($q) {
                    $q->where('status', 'completed')
                        ->whereBetween('end_time', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
                }])
                ->orderByDesc('job_cards_as_technician_count')
                ->limit(5)
                ->get(['id', 'name', 'email']),
            'most_serviced_vehicles' => Vehicle::withCount('jobCards')
                ->orderByDesc('job_cards_count')
                ->limit(5)
                ->get(),
        ];
    }

    private function getChartData(): array
    {
        $lastDays = 30;
        $dailyRevenue = [];
        $dailyAppointments = [];

        for ($i = $lastDays - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dailyRevenue[$date->format('M d')] = Invoice::where('status', 'paid')
                ->whereDate('issue_date', $date)
                ->sum('total_amount');
            $dailyAppointments[$date->format('M d')] = Appointment::whereDate('appointment_date', $date)->count();
        }

        $appointmentStatus = [
            'pending' => Appointment::where('status', 'pending')->count(),
            'confirmed' => Appointment::where('status', 'confirmed')->count(),
            'in-progress' => Appointment::where('status', 'in-progress')->count(),
            'completed' => Appointment::where('status', 'completed')->count(),
            'cancelled' => Appointment::where('status', 'cancelled')->count(),
        ];

        $jobCardStatus = [
            'open' => JobCard::where('status', 'open')->count(),
            'in-progress' => JobCard::where('status', 'in-progress')->count(),
            'waiting-parts' => JobCard::where('status', 'waiting-parts')->count(),
            'quality-check' => JobCard::where('status', 'quality-check')->count(),
            'completed' => JobCard::where('status', 'completed')->count(),
        ];

        return [
            'daily_revenue' => $dailyRevenue,
            'daily_appointments' => $dailyAppointments,
            'appointment_status' => $appointmentStatus,
            'job_card_status' => $jobCardStatus,
        ];
    }
}
