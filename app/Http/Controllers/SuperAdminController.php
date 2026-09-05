<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use App\Models\User;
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

        return view('superadmin.dashboard', compact('users', 'openTicketCount'));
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
}

