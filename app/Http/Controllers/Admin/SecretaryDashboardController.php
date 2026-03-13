<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Quote;
use App\Models\Vehicle;
use Illuminate\View\View;
use Carbon\Carbon;

class SecretaryDashboardController extends Controller
{
    public function index(): View
    {
        $stats = $this->getStats();
        $todayAppointments = $this->getTodayAppointments();
        $pendingQuotes = $this->getPendingQuotes();
        $pendingInvoices = $this->getPendingInvoices();
        $upcomingAppointments = $this->getUpcomingAppointments();
        $charts = $this->getChartData();

        return view('dashboards.secretary.index', compact(
            'stats',
            'todayAppointments',
            'pendingQuotes',
            'pendingInvoices',
            'upcomingAppointments',
            'charts'
        ));
    }

    private function getStats(): array
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        return [
            'appointments_today' => Appointment::whereDate('appointment_date', $today)->count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'confirmed_appointments' => Appointment::where('status', 'confirmed')->count(),
            'total_customers' => Customer::count(),
            'pending_quotes' => Quote::where('status', 'draft')->count(),
            'pending_invoices' => Invoice::whereIn('status', ['draft', 'sent', 'partial'])->count(),
            'overdue_invoices' => Invoice::where('status', 'overdue')->count(),
            'this_month_revenue' => Invoice::where('status', 'paid')
                ->whereBetween('issue_date', [$thisMonth, $thisMonth->copy()->endOfMonth()])
                ->sum('total_amount'),
            'this_month_payments' => Payment::whereBetween('payment_date', [$thisMonth, $thisMonth->copy()->endOfMonth()])->count(),
            'this_month_appointments' => Appointment::whereBetween('appointment_date', [$thisMonth, $thisMonth->copy()->endOfMonth()])->count(),
        ];
    }

    private function getTodayAppointments(): array
    {
        return Appointment::with('customer.user', 'vehicle', 'serviceAdvisor')
            ->whereDate('appointment_date', Carbon::today())
            ->get()
            ->toArray();
    }

    private function getPendingQuotes(): array
    {
        return Quote::with('customer.user', 'vehicle')
            ->where('status', 'draft')
            ->latest()
            ->limit(5)
            ->get()
            ->toArray();
    }

    private function getPendingInvoices(): array
    {
        return Invoice::with('customer.user', 'vehicle')
            ->whereIn('status', ['draft', 'sent', 'partial'])
            ->latest()
            ->limit(5)
            ->get()
            ->toArray();
    }

    private function getUpcomingAppointments(): array
    {
        return Appointment::with('customer.user', 'vehicle')
            ->where('appointment_date', '>=', Carbon::now())
            ->where('status', '!=', 'cancelled')
            ->orderBy('appointment_date')
            ->limit(10)
            ->get()
            ->toArray();
    }

    private function getChartData(): array
    {
        $lastDays = 30;
        $dailyAppointments = [];
        $dailyRevenue = [];

        for ($i = $lastDays - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dailyAppointments[$date->format('M d')] = Appointment::whereDate('appointment_date', $date)->count();
            $dailyRevenue[$date->format('M d')] = Payment::whereDate('payment_date', $date)->sum('amount');
        }

        $appointmentStatus = [
            'pending' => Appointment::where('status', 'pending')->count(),
            'confirmed' => Appointment::where('status', 'confirmed')->count(),
            'in-progress' => Appointment::where('status', 'in-progress')->count(),
            'completed' => Appointment::where('status', 'completed')->count(),
            'cancelled' => Appointment::where('status', 'cancelled')->count(),
        ];

        $invoiceStatus = [
            'draft' => Invoice::where('status', 'draft')->count(),
            'sent' => Invoice::where('status', 'sent')->count(),
            'partial' => Invoice::where('status', 'partial')->count(),
            'paid' => Invoice::where('status', 'paid')->count(),
            'overdue' => Invoice::where('status', 'overdue')->count(),
            'cancelled' => Invoice::where('status', 'cancelled')->count(),
        ];

        return [
            'daily_appointments' => $dailyAppointments,
            'daily_revenue' => $dailyRevenue,
            'appointment_status' => $appointmentStatus,
            'invoice_status' => $invoiceStatus,
        ];
    }
}
