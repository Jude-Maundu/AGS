<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\Appointment;
use App\Models\JobCard;
use App\Models\TimeLog;

/**
 * Dashboard Service
 * 
 * Centralized service for dashboard data calculations and retrievals
 * Reduces code duplication across multiple controllers
 */
class DashboardService
{
    /**
     * Calculate total revenue for a date range
     */
    public static function calculateRevenue($startDate = null, $endDate = null)
    {
        $query = Invoice::where('status', 'paid');

        if ($startDate && $endDate) {
            $query->whereBetween('issue_date', [$startDate, $endDate]);
        }

        return $query->sum('total_amount');
    }

    /**
     * Get appointment statistics
     */
    public static function getAppointmentStats($days = 30)
    {
        $startDate = Carbon::now()->subDays($days);

        return [
            'total' => Appointment::count(),
            'pending' => Appointment::where('status', 'pending')->count(),
            'confirmed' => Appointment::where('status', 'confirmed')->count(),
            'completed' => Appointment::where('status', 'completed')->count(),
            'cancelled' => Appointment::where('status', 'cancelled')->count(),
            'today' => Appointment::whereDate('appointment_date', Carbon::today())->count(),
            'this_month' => Appointment::whereBetween('appointment_date', [
                Carbon::now()->startOfMonth(),
                Carbon::now()->endOfMonth(),
            ])->count(),
        ];
    }

    /**
     * Get job card statistics
     */
    public static function getJobCardStats($days = 30)
    {
        return [
            'open' => JobCard::where('status', 'open')->count(),
            'in_progress' => JobCard::where('status', 'in-progress')->count(),
            'waiting_parts' => JobCard::where('status', 'waiting-parts')->count(),
            'quality_check' => JobCard::where('status', 'quality-check')->count(),
            'completed' => JobCard::where('status', 'completed')->count(),
            'this_month' => JobCard::where('status', 'completed')
                ->whereBetween('end_time', [
                    Carbon::now()->startOfMonth(),
                    Carbon::now()->endOfMonth(),
                ])->count(),
        ];
    }

    /**
     * Get daily trend data for charts
     */
    public static function getDailyTrend($type = 'revenue', $days = 30)
    {
        $trend = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $key = $date->format('M d');

            if ($type === 'revenue') {
                $trend[$key] = Invoice::where('status', 'paid')
                    ->whereDate('issue_date', $date)
                    ->sum('total_amount');
            } elseif ($type === 'appointments') {
                $trend[$key] = Appointment::whereDate('appointment_date', $date)->count();
            } elseif ($type === 'jobs') {
                $trend[$key] = JobCard::where('status', 'completed')
                    ->whereDate('end_time', $date)
                    ->count();
            } elseif ($type === 'hours') {
                $trend[$key] = TimeLog::whereDate('start_time', $date)
                    ->sum('duration_minutes') / 60;
            }
        }

        return $trend;
    }

    /**
     * Get status distribution
     */
    public static function getStatusDistribution($model = 'appointment')
    {
        if ($model === 'appointment') {
            return [
                'pending' => Appointment::where('status', 'pending')->count(),
                'confirmed' => Appointment::where('status', 'confirmed')->count(),
                'in-progress' => Appointment::where('status', 'in-progress')->count(),
                'completed' => Appointment::where('status', 'completed')->count(),
                'cancelled' => Appointment::where('status', 'cancelled')->count(),
            ];
        } elseif ($model === 'job_card') {
            return [
                'open' => JobCard::where('status', 'open')->count(),
                'in-progress' => JobCard::where('status', 'in-progress')->count(),
                'waiting-parts' => JobCard::where('status', 'waiting-parts')->count(),
                'quality-check' => JobCard::where('status', 'quality-check')->count(),
                'completed' => JobCard::where('status', 'completed')->count(),
            ];
        } elseif ($model === 'invoice') {
            return [
                'draft' => Invoice::where('status', 'draft')->count(),
                'sent' => Invoice::where('status', 'sent')->count(),
                'partial' => Invoice::where('status', 'partial')->count(),
                'paid' => Invoice::where('status', 'paid')->count(),
                'overdue' => Invoice::where('status', 'overdue')->count(),
                'cancelled' => Invoice::where('status', 'cancelled')->count(),
            ];
        }

        return [];
    }

    /**
     * Get technician performance metrics
     */
    public static function getTechnicianPerformance($technicianId, $days = 30)
    {
        $startDate = Carbon::now()->subDays($days)->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        $completedJobs = JobCard::where('technician_id', $technicianId)
            ->where('status', 'completed')
            ->whereBetween('end_time', [$startDate, $endDate])
            ->get();

        $totalHours = TimeLog::where('technician_id', $technicianId)
            ->whereBetween('start_time', [$startDate, $endDate])
            ->sum('duration_minutes') / 60;

        return [
            'jobs_completed' => $completedJobs->count(),
            'average_time_per_job' => $completedJobs->count() > 0 ? round($totalHours / $completedJobs->count(), 2) : 0,
            'quality_pass_rate' => $completedJobs->where('quality_check_status', 'passed')->count() . '/' . $completedJobs->count(),
            'total_hours' => round($totalHours, 2),
            'revenue_generated' => $completedJobs->sum('labor_cost'),
        ];
    }

    /**
     * Calculate pending amounts
     */
    public static function getPendingAmounts()
    {
        return [
            'overdue_invoices' => Invoice::where('status', 'overdue')->sum('balance_due'),
            'pending_payments' => Invoice::whereIn('status', ['partial', 'overdue'])->sum('balance_due'),
            'draft_invoices' => Invoice::where('status', 'draft')->sum('total_amount'),
        ];
    }

    /**
     * Get alerts and warnings
     */
    public static function getAlerts()
    {
        return [
            'low_stock_parts' => Part::whereColumn('stock_quantity', '<=', 'minimum_stock')->count(),
            'overdue_invoices' => Invoice::where('status', 'overdue')->count(),
            'pending_quality_checks' => JobCard::where('status', 'quality-check')->count(),
            'quality_failures' => JobCard::where('quality_check_status', 'failed')->count(),
        ];
    }

    /**
     * Format currency for display
     */
    public static function formatCurrency($amount)
    {
        return 'Ksh ' . number_format($amount, 2);
    }

    /**
     * Format percentage
     */
    public static function formatPercentage($value, $decimals = 1)
    {
        return round($value * 100, $decimals) . '%';
    }

    /**
     * Get growth percentage
     */
    public static function getGrowthPercentage($current, $previous)
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }

        return round((($current - $previous) / $previous) * 100, 2);
    }
}
