<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;
use App\Models\ServiceRequest;

class FeedbackController extends Controller
{
    // Display completed requests eligible for feedback
    public function index()
    {
        $requests = ServiceRequest::where('customer_id', auth()->id())
            ->where('status', 'completed')
            ->with('feedback', 'category')
            ->latest()
            ->get();

        return view('customer.feedback.index', compact('requests'));
    }

    // Display feedback form
    public function create($id)
    {
        $serviceRequest = ServiceRequest::where('customer_id', auth()->id())
            ->where('status', 'completed')
            ->findOrFail($id);

        if ($serviceRequest->feedback) {
            return redirect()
                ->route('customer.feedback.index')
                ->with('error', 'Feedback has already been submitted.');
        }

        return view('customer.feedback.create', compact('serviceRequest'));
    }

    // Save feedback
    public function store(Request $request, $id)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comments' => 'nullable|string|max:1000',
        ]);

        $serviceRequest = ServiceRequest::where('customer_id', auth()->id())
            ->where('status', 'completed')
            ->findOrFail($id);

        if ($serviceRequest->feedback) {
            return redirect()
                ->route('customer.feedback.index')
                ->with('error', 'Feedback has already been submitted.');
        }

        Feedback::create([
            'service_request_id' => $serviceRequest->id,
            'customer_id' => auth()->id(),
            'rating' => $validated['rating'],
            'comments' => $validated['comments'] ?? null,
        ]);

        return redirect()
            ->route('customer.feedback.index')
            ->with('success', 'Thank you for your feedback!');
    }
}