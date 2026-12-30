<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WorkOrder;
use App\Models\ServiceRequest;
use Illuminate\Support\Facades\DB;

class TechnicianController extends Controller
{
    // Display technician's assigned work orders
    public function dashboard()
    {
        $workOrders = WorkOrder::where('technician_id', auth()->id())
            ->with('serviceRequest.category')
            ->latest()
            ->get();

        $totalJobs = $workOrders->count();

        $assignedJobs = $workOrders->where('status', 'assigned')->count();

        $inProgressJobs = $workOrders->where('status', 'in_progress')->count();

        $completedJobs = $workOrders->where('status', 'completed')->count();

        return view('technician.dashboard', compact(
            'workOrders',
            'totalJobs',
            'assignedJobs',
            'inProgressJobs',
            'completedJobs'
        ));
    }

    // Display all assigned work orders
    public function index()
    {
        $workOrders = WorkOrder::where('technician_id', auth()->id())
            ->with('serviceRequest.category')
            ->latest()
            ->get();

        return view('technician.work-orders.index', compact('workOrders'));
    }


    // Display individual work order details
    public function show($id)
    {
        $workOrder = WorkOrder::where('technician_id', auth()->id())
            ->with('serviceRequest.category')
            ->findOrFail($id);

        return view('technician.work-orders.show', compact('workOrder'));
    }

    // Update work order status
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:in_progress,completed',
            'completion_notes' => 'nullable|string',
        ]);

        $workOrder = WorkOrder::where('technician_id', auth()->id())
            ->findOrFail($id);

        if ($workOrder->status == 'completed') {
            return back()->with('error', 'This work order is already completed.');
        }

        if (
            $workOrder->status == 'assigned' &&
            $validated['status'] != 'in_progress'
        ) {
            return back()->with('error', 'Start the work before completing it.');
        }

        DB::transaction(function () use ($workOrder, $validated) {

            $workOrder->status = $validated['status'];

            if ($validated['status'] == 'in_progress') {
                $workOrder->started_at = now();

                $workOrder->serviceRequest->update([
                    'status' => 'in_progress',
                ]);
            }

            if ($validated['status'] == 'completed') {
                $workOrder->completed_at = now();

                $workOrder->completion_notes = $validated['completion_notes'] ?? null;

                $workOrder->serviceRequest->update([
                    'status' => 'completed',
                ]);
            }

            $workOrder->save();

        });

        return back()->with('success', 'Work order status updated successfully.');
    }
}