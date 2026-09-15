<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionRequest;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function show()
    {
        $pendingRequest = auth()->user()->subscriptionRequests()->where('status', 'pending')->latest()->first();

        return view('subscription.show', compact('pendingRequest'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'requested_plan' => 'required|in:growth,agency',
            'payment_reference' => 'required|string|max:100',
        ]);

        auth()->user()->subscriptionRequests()->create([
            'requested_plan' => $validated['requested_plan'],
            'payment_reference' => $validated['payment_reference'],
            'status' => 'pending',
        ]);

        return redirect()->route('subscription.show')->with('success', 'Your upgrade request has been submitted and is awaiting approval.');
    }

}
