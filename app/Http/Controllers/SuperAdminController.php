<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SupportTicket;
use App\Models\SubscriptionRequest;
use Illuminate\Http\Request;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $users = User::where('role', 'admin')
            ->withCount(['clients', 'supportTickets'])
            ->latest()
            ->get();

        $openTicketCount = SupportTicket::where('status', 'open')->count();

        $pendingSubCount = SubscriptionRequest::where('status', 'pending')->count();

        return view('superadmin.dashboard', compact('users', 'openTicketCount', 'pendingSubCount'));
    }

    public function suspend(User $user)
    {
        $user->update(['account_status' => 'suspended']);
        return back()->with('success', 'Account suspended.');
    }

    public function activate(User $user)
    {
        $user->update(['account_status' => 'active']);
        return back()->with('success', 'Account reactivated.');
    }

    public function updatePlan(Request $request, User $user)
    {
        $request->validate(['plan' => 'required|in:free,growth,agency']);
        $user->update(['plan' => $request->plan]);
        return back()->with('success', 'Plan updated.');
    }

    public function tickets()
    {
        $tickets = SupportTicket::with('user')->latest()->get();
        return view('superadmin.tickets', compact('tickets'));
    }

    public function respondTicket(Request $request, SupportTicket $ticket)
    {
        $request->validate(['admin_reply' => 'required|string']);
        $ticket->update(['admin_reply' => $request->admin_reply, 'status' => 'resolved']);
        return back()->with('success', 'Reply sent.');
    }

    public function subscriptionRequests()
    {
        $requests = SubscriptionRequest::with('user')->where('status', 'pending')->latest()->get();
        return view('superadmin.subscriptions', compact('requests'));
    }

    public function approveSubscription(SubscriptionRequest $subRequest)
    {
        $subRequest->user->update([
            'plan' => $subRequest->requested_plan,
            'billing_cycle' => $subRequest->billing_cycle,
        ]);
        $subRequest->update(['status' => 'approved']);

        if ($subRequest->supportTicket) {
            $subRequest->supportTicket->update([
                'admin_reply' => "Your upgrade to the " . ucfirst($subRequest->requested_plan) . " (" . ucfirst($subRequest->billing_cycle) . ") plan has been approved and is now active. Thank you!",
                'status' => 'resolved',
            ]);
        }

        return back()->with('success', 'Subscription approved and plan updated.');
    }

    public function rejectSubscription(SubscriptionRequest $subRequest)
    {
        $subRequest->update(['status' => 'rejected']);

        if ($subRequest->supportTicket) {
            $subRequest->supportTicket->update([
                'admin_reply' => "We were unable to verify your payment reference for the " . ucfirst($subRequest->requested_plan) . " (" . ucfirst($subRequest->billing_cycle) . ") plan. Please submit a new request with a valid reference, or contact support.",
                'status' => 'resolved',
            ]);
        }

        return back()->with('success', 'Request rejected.');
    }


}

