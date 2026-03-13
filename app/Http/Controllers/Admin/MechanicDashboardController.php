<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobCard;
use App\Models\Task;
use App\Models\TimeLog;
use App\Models\Inspection;
use App\Models\PartUsage;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Carbon\Carbon;

class MechanicDashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $stats = $this->getStats($user);
        $activeJobCards = $this->getActiveJobCards($user);
        $todayJobCards = $this->getTodayJobCards($user);
        $myTasks = $this->getMyTasks($user);
        $pendingInspections = $this->getPendingInspections($user);
        $performance = $this->getPerformanceMetrics($user);
        $charts = $this->getChartData($user);

        return view('dashboards.mechanic.index', compact(
            'stats',
            'activeJobCards',
            'todayJobCards',
            'myTasks',
            'pendingInspections',
            'performance',
            'charts'
        ));
    }

    private function getStats($user): array
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        return [
            'active_job_cards' => JobCard::where('technician_id', $user->id)
                ->whereIn('status', ['open', 'in-progress', 'waiting-parts'])
                ->count(),
            'completed_today' => JobCard::where('technician_id', $user->id)
                ->where('status', 'completed')
                ->whereDate('end_time', $today)
                ->count(),
            'quality_checks_pending' => JobCard::where('status', 'quality-check')->count(),
            'total_hours_logged' => TimeLog::where('technician_id', $user->id)
                ->whereDate('start_time', $today)
                ->sum('duration_minutes') / 60,
            'this_month_completed' => JobCard::where('technician_id', $user->id)
                ->where('status', 'completed')
                ->whereBetween('end_time', [$thisMonth, $thisMonth->copy()->endOfMonth()])
                ->count(),
            'this_month_hours' => TimeLog::where('technician_id', $user->id)
                ->whereBetween('start_time', [$thisMonth, $thisMonth->copy()->endOfMonth()])
                ->sum('duration_minutes') / 60,
            'pending_tasks' => Task::whereIn('job_card_id', JobCard::where('technician_id', $user->id)->pluck('id'))
                ->where('status', '!=', 'completed')
                ->count(),
            'total_revenue_generated' => JobCard::where('job_cards.technician_id', $user->id)
                ->where('job_cards.status', 'completed')
                ->leftJoin('part_usages', 'job_cards.id', '=', 'part_usages.job_card_id')
                ->sum('part_usages.total_price') ?? 0,
        ];
    }

    private function getActiveJobCards($user): array
    {
        return JobCard::where('technician_id', $user->id)
            ->whereIn('status', ['open', 'in-progress', 'waiting-parts'])
            ->with('vehicle', 'workBay', 'appointment')
            ->latest()
            ->get()
            ->toArray();
    }

    private function getTodayJobCards($user): array
    {
        return JobCard::where('technician_id', $user->id)
            ->where('start_time', '>=', Carbon::today())
            ->orderBy('start_time')
            ->with('vehicle', 'appointment')
            ->get()
            ->toArray();
    }

    private function getMyTasks($user): array
    {
        $jobCardIds = JobCard::where('technician_id', $user->id)->pluck('id');

        return Task::whereIn('job_card_id', $jobCardIds)
            ->where('status', '!=', 'completed')
            ->with('jobCard.vehicle')
            ->orderBy('sort_order')
            ->latest()
            ->limit(10)
            ->get()
            ->toArray();
    }

    private function getPendingInspections($user): array
    {
        return Inspection::where('inspector_id', $user->id)
            ->with('jobCard.vehicle', 'jobCard.appointment')
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->latest()
            ->limit(5)
            ->get()
            ->toArray();
    }

    private function getPerformanceMetrics($user): array
    {
        $thisMonth = Carbon::now()->startOfMonth();

        $completedJobs = JobCard::where('technician_id', $user->id)
            ->where('status', 'completed')
            ->whereBetween('end_time', [$thisMonth, $thisMonth->copy()->endOfMonth()])
            ->get();

        $totalHours = TimeLog::where('technician_id', $user->id)
            ->whereBetween('start_time', [$thisMonth, $thisMonth->copy()->endOfMonth()])
            ->sum('duration_minutes') / 60;

        return [
            'jobs_completed' => $completedJobs->count(),
            'average_time_per_job' => $completedJobs->count() > 0 ? round($totalHours / $completedJobs->count(), 2) : 0,
            'quality_pass_rate' => $completedJobs->where('quality_check_status', 'passed')->count() . '/' . $completedJobs->count(),
            'total_parts_used' => PartUsage::whereIn('job_card_id', $completedJobs->pluck('id'))->count(),
        ];
    }

    private function getChartData($user): array
    {
        $lastDays = 30;
        $dailyHours = [];
        $dailyJobs = [];

        for ($i = $lastDays - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dailyHours[$date->format('M d')] = TimeLog::where('technician_id', $user->id)
                ->whereDate('start_time', $date)
                ->sum('duration_minutes') / 60;
            $dailyJobs[$date->format('M d')] = JobCard::where('technician_id', $user->id)
                ->where('status', 'completed')
                ->whereDate('end_time', $date)
                ->count();
        }

        $jobCardStatus = [
            'open' => JobCard::where('technician_id', $user->id)->where('status', 'open')->count(),
            'in-progress' => JobCard::where('technician_id', $user->id)->where('status', 'in-progress')->count(),
            'waiting-parts' => JobCard::where('technician_id', $user->id)->where('status', 'waiting-parts')->count(),
            'quality-check' => JobCard::where('technician_id', $user->id)->where('status', 'quality-check')->count(),
            'completed' => JobCard::where('technician_id', $user->id)->where('status', 'completed')->count(),
        ];

        return [
            'daily_hours' => $dailyHours,
            'daily_jobs' => $dailyJobs,
            'job_card_status' => $jobCardStatus,
        ];
    }
}
