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
            'plan_choice' => 'required|in:growth_monthly,growth_yearly,agency_monthly,agency_yearly',
            'payment_reference' => 'required|string|max:100',
        ]);

        [$plan, $cycle] = explode('_', $validated['plan_choice']);

        $ticket = auth()->user()->supportTickets()->create([
            'subject' => 'Subscription Upgrade Request: ' . ucfirst($plan) . ' (' . ucfirst($cycle) . ')',
            'message' => "Requested plan: " . ucfirst($plan) . "\nBilling cycle: " . ucfirst($cycle) . "\nPayment reference: {$validated['payment_reference']}\n\nThis request is awaiting approval.",
            'status' => 'open',
        ]);

        auth()->user()->subscriptionRequests()->create([
            'requested_plan' => $plan,
            'billing_cycle' => $cycle,
            'payment_reference' => $validated['payment_reference'],
            'status' => 'pending',
            'support_ticket_id' => $ticket->id,
        ]);

        return redirect()->route('subscription.show')->with('success', 'Your upgrade request has been submitted and is awaiting approval.');
    }


}
