<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ServiceRequest;
use App\Models\WorkOrder;
use Illuminate\Support\Facades\DB;

class ManagerController extends Controller
{
    // Manager dashboard
    public function dashboard()
    {
        $totalRequests = ServiceRequest::count();

        $pendingRequests = ServiceRequest::where('status', 'pending')->count();

        $assignedRequests = ServiceRequest::where('status', 'assigned')->count();

        $completedRequests = ServiceRequest::where('status', 'completed')->count();

        $totalCustomers = User::where('role', 'customer')->count();

        $totalTechnicians = User::where('role', 'technician')->count();

        $recentRequests = ServiceRequest::with(['customer', 'category'])
            ->latest()
            ->take(5)
            ->get();

        return view('manager.dashboard', compact(
            'totalRequests',
            'pendingRequests',
            'assignedRequests',
            'completedRequests',
            'totalCustomers',
            'totalTechnicians',
            'recentRequests'
        ));
    }

    // Display all service requests
    public function requests()
    {
        $requests = ServiceRequest::with(['customer', 'category'])
            ->latest()
            ->get();

        return view('manager.requests.index', compact('requests'));
    }

    // Display individual request details
    public function showRequest($id)
    {
        $request = ServiceRequest::with([
            'customer',
            'category',
            'workOrders.technician'
        ])->findOrFail($id);

        $technicians = User::where('role', 'technician')
            ->where('is_active', true)
            ->get();

        return view('manager.requests.show', compact(
            'request',
            'technicians'
        ));
    }

    // Assign technician and create work order
    public function assignTechnician(Request $request, $id)
    {
        $validated = $request->validate([
            'technician_id' => 'required|exists:users,id',
            'scheduled_date' => 'nullable|date|after_or_equal:today',
        ]);

        $serviceRequest = ServiceRequest::findOrFail($id);

        // Check whether request is already assigned or completed
        if ($serviceRequest->status != 'pending') {
            return back()->with('error', 'This request cannot be assigned again.');
        }

        // Make sure selected user is an active technician
        $technician = User::where('id', $validated['technician_id'])
            ->where('role', 'technician')
            ->where('is_active', true)
            ->first();

        if (!$technician) {
            return back()->with('error', 'Please select a valid technician.');
        }

        DB::transaction(function () use ($validated, $id) {

        $serviceRequest = ServiceRequest::whereKey($id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($serviceRequest->status != 'pending') {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'technician_id' => 'This request has already been assigned or processed.'
            ]);
        }

        WorkOrder::create([
            'service_request_id' => $serviceRequest->id,
            'technician_id' => $validated['technician_id'],
            'assigned_by' => auth()->id(),
            'scheduled_date' => $validated['scheduled_date'] ?? null,
            'status' => 'assigned',
        ]);

        $serviceRequest->update([
            'status' => 'assigned',
        ]);

        });

        return redirect()
            ->route('manager.requests.show', $id)
            ->with('success', 'Technician assigned and work order created successfully.');
    }

    // Display all customers
    public function customers()
    {
        $customers = User::where('role', 'customer')
            ->latest()
            ->get();

        return view('manager.customers.index', compact('customers'));
    }


    // Display all technicians
    public function technicians()
    {
        $technicians = User::where('role', 'technician')
            ->latest()
            ->get();

        return view('manager.technicians.index', compact('technicians'));
    }


    // Display technician creation form
    public function createTechnician()
    {
        return view('manager.technicians.create');
    }


    // Store technician account
    public function storeTechnician(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => $validated['password'],
            'role' => 'technician',
            'is_active' => true,
        ]);

        return redirect()
            ->route('manager.technicians.index')
            ->with('success', 'Technician account created successfully.');
    }


    // Activate or deactivate technician
    public function toggleTechnician($id)
    {
        $technician = User::where('role', 'technician')
            ->findOrFail($id);

        $technician->update([
            'is_active' => !$technician->is_active,
        ]);

        return back()->with(
            'success',
            'Technician account status updated successfully.'
        );
    }

    // Generate system reports
    public function reports()
    {
        $totalRequests = ServiceRequest::count();

        $pendingRequests = ServiceRequest::where('status', 'pending')->count();

        $assignedRequests = ServiceRequest::where('status', 'assigned')->count();

        $inProgressRequests = ServiceRequest::where('status', 'in_progress')->count();

        $completedRequests = ServiceRequest::where('status', 'completed')->count();

        $totalCustomers = User::where('role', 'customer')->count();

        $totalTechnicians = User::where('role', 'technician')->count();

        $averageRating = \App\Models\Feedback::avg('rating') ?? 0;

        $technicianPerformance = User::where('role', 'technician')
            ->withCount('assignedWorkOrders')
            ->withCount([
                'assignedWorkOrders as completed_work_orders_count' => function ($query) {
                    $query->where('status', 'completed');
                }
            ])
            ->get();

        return view('manager.reports.index', compact(
            'totalRequests',
            'pendingRequests',
            'assignedRequests',
            'inProgressRequests',
            'completedRequests',
            'totalCustomers',
            'totalTechnicians',
            'averageRating',
            'technicianPerformance'
        ));
    }

}