<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user || !$user->role) {
            return redirect('/')->with('error', 'User role not assigned');
        }

        return match ($user->role->name) {
            'admin' => redirect()->route('admin.dashboard'),
            'manager' => redirect()->route('admin.dashboard'),
            'service_advisor' => redirect()->route('secretary.dashboard'),
            'secretary' => redirect()->route('secretary.dashboard'),
            'mechanic' => redirect()->route('mechanic.dashboard'),
            'technician' => redirect()->route('mechanic.dashboard'),
            'cashier' => redirect()->route('secretary.dashboard'),
            'customer' => redirect()->route('customer.portal'),
            default => redirect('/')->with('error', 'Invalid role'),
        };
    }
}
