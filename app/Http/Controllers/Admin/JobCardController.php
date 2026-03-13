<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobCard;
use App\Models\Vehicle;
use App\Models\Appointment;
use App\Models\WorkBay;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class JobCardController extends Controller
{
    public function index(): View
    {
        $jobCards = JobCard::with(['vehicle', 'appointment', 'workBay'])->paginate(15);
        return view('admin.jobcards.index', compact('jobCards'));
    }

    public function create(): View
    {
        $vehicles = Vehicle::all();
        $appointments = Appointment::where('status', 'confirmed')->get();
        $workBays = WorkBay::all();
        return view('admin.jobcards.create', compact('vehicles', 'appointments', 'workBays'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'job_number' => 'required|string|unique:job_cards',
            'work_bay_id' => 'nullable|exists:work_bays,id',
            'customer_complaint' => 'nullable|string',
            'technician_notes' => 'nullable|string',
            'internal_notes' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'status' => 'required|in:open,in-progress,waiting-parts,quality-check,completed',
            'total_hours' => 'nullable|numeric|min:0',
        ]);

        JobCard::create($validated);

        return redirect()->route('admin.jobcards.index')->with('success', 'Job Card created successfully');
    }

    public function show(JobCard $jobCard): View
    {
        $jobCard->load('vehicle', 'appointment', 'workBay', 'timeLogs', 'partUsages');
        return view('admin.jobcards.show', compact('jobCard'));
    }

    public function edit(JobCard $jobCard): View
    {
        $vehicles = Vehicle::all();
        $appointments = Appointment::all();
        $workBays = WorkBay::all();
        return view('admin.jobcards.edit', compact('jobCard', 'vehicles', 'appointments', 'workBays'));
    }

    public function update(Request $request, JobCard $jobCard): RedirectResponse
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'job_number' => 'required|string|unique:job_cards,job_number,' . $jobCard->id,
            'work_bay_id' => 'nullable|exists:work_bays,id',
            'customer_complaint' => 'nullable|string',
            'technician_notes' => 'nullable|string',
            'internal_notes' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'status' => 'required|in:open,in-progress,waiting-parts,quality-check,completed',
            'total_hours' => 'nullable|numeric|min:0',
        ]);

        $jobCard->update($validated);

        return redirect()->route('admin.jobcards.index')->with('success', 'Job Card updated successfully');
    }

    public function destroy(JobCard $jobCard): RedirectResponse
    {
        $jobCard->delete();
        return redirect()->route('admin.jobcards.index')->with('success', 'Job Card deleted successfully');
    }
}
