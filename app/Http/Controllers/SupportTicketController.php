<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SupportTicketController extends Controller
{
    public function index()
    {
        $tickets = auth()->user()->supportTickets()->latest()->get();
        return view('support.index', compact('tickets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:150',
            'message' => 'required|string',
        ]);

        auth()->user()->supportTickets()->create($validated);

        return redirect()->route('support.index')->with('success', 'Your message has been sent to support.');
    }
}

