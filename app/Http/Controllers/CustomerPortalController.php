<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class CustomerPortalController extends Controller
{
    /**
     * Show the customer portal dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect('/login');
        }

        return view('customer.portal', [
            'user' => $user,
        ]);
    }
}
