<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = auth()->user()->clients()->latest()->get();

        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'company' => 'nullable|string|max:150',
            'client_type' => 'nullable|string|max:100',
            'tax_id' => 'nullable|string|max:50',
            'email' => 'required|email|unique:clients,email',
            'phone' => 'nullable|string|max:20',
            'status' => 'nullable|in:active,archived',
            'notes' => 'nullable|string',
        ]);

        auth()->user()->clients()->create($validated);

        return redirect()->route('clients.index')->with('success', 'Client added successfully.');
    }

    public function edit(Client $client)
    {
        abort_unless($client->user_id === auth()->id(), 403);

        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        abort_unless($client->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'company' => 'nullable|string|max:150',
            'client_type' => 'nullable|string|max:100',
            'tax_id' => 'nullable|string|max:50',
            'email' => 'required|email|unique:clients,email,' . $client->id,
            'phone' => 'nullable|string|max:20',
            'status' => 'nullable|in:active,archived',
            'notes' => 'nullable|string',
        ]);

        $client->update($validated);

        return redirect()->route('clients.index')->with('success', 'Client updated successfully.');
    }

    public function archive(Client $client)
    {
        abort_unless($client->user_id === auth()->id(), 403);

        $client->update(['status' => 'archived']);

        return redirect()->route('clients.index')->with('success', 'Client archived.');
    }
}
