<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceRequest;

class DashboardController extends Controller
{
    public function customerDashboard()
    {
        // Get the currently logged-in customer
        $customer = auth()->user();

        // Count all requests submitted by this customer
        $totalRequests = ServiceRequest::where(
            'customer_id',
            $customer->id
        )->count();

        // Count pending requests
        $pendingRequests = ServiceRequest::where(
            'customer_id',
            $customer->id
        )->where('status', 'pending')->count();

        // Count requests currently in progress
        $inProgressRequests = ServiceRequest::where(
            'customer_id',
            $customer->id
        )->where('status', 'in_progress')->count();

        // Count completed requests
        $completedRequests = ServiceRequest::where(
            'customer_id',
            $customer->id
        )->where('status', 'completed')->count();

        // Get the customer's five most recent requests
        $recentRequests = ServiceRequest::where(
            'customer_id',
            $customer->id
        )
        ->with('category')
        ->latest()
        ->take(5)
        ->get();

        return view('customer.dashboard', compact(
            'customer',
            'totalRequests',
            'pendingRequests',
            'inProgressRequests',
            'completedRequests',
            'recentRequests'
        ));
    }
}