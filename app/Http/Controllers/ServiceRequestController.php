<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceRequest;
use App\Models\ServiceCategory;

class ServiceRequestController extends Controller
{
    // Display all requests submitted by the logged-in customer
    public function index()
    {
        $requests = ServiceRequest::where('customer_id', auth()->id())
            ->with('category')
            ->latest()
            ->get();

        return view('customer.requests.index', compact('requests'));
    }

    // Display the form for creating a new request
    public function create()
    {
        $categories = ServiceCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('customer.requests.create', compact('categories'));
    }

    // Save the submitted service request
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:service_categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'nullable|string|max:255',
            'priority' => 'required|in:low,normal,high',
        ]);

        ServiceRequest::create([
            'customer_id' => auth()->id(),
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location' => $validated['location'] ?? null,
            'priority' => $validated['priority'],
            'status' => 'pending',
        ]);

        return redirect()
            ->route('customer.requests.index')
            ->with('success', 'Your service request has been submitted successfully.');
    }

    // Display details of a particular service request
    public function show($id)
    {
        $request = ServiceRequest::where('customer_id', auth()->id())
            ->with(['category', 'workOrders.technician'])
            ->findOrFail($id);

        return view('customer.requests.show', compact('request'));
    }
}