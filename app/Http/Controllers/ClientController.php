<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = auth()->user()->clients()->latest()->get();

        return view('admin.clients.index', compact('clients'))->with('filter', 'all');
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

    public function active(Client $client)
    {
        abort_unless($client->user_id === auth()->id(), 403);

        $client->update(['status' => 'active']);

        return redirect()->route('clients.index')->with('success', 'Client activated.');
    }

     public function destroy(Client $client)
    {
        abort_unless($client->user_id === auth()->id(), 403);
        abort_unless($client->status === 'archived', 403);

        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Client deleted successfully.');
    }

    public function show(Client $client)
    {
        abort_unless($client->user_id === auth()->id(), 403);
        $client->load(['projects', 'files']);

        $projects = $client->projects()->latest()->get();
        $files    = $client->files()->latest()->get();

        return view('admin.clients.show', compact('client', 'projects', 'files'));
    }

    public function activeClients()
    {
        $clients = auth()->user()
            ->clients()
            ->where('status', 'active')
            ->latest()
            ->get();

        return view('admin.clients.index', compact('clients'))->with('filter', 'active');
    }

    public function archivedClients()
    {
        $clients = auth()->user()
            ->clients()
            ->where('status', 'archived')
            ->latest()
            ->get();

        return view('admin.clients.index', compact('clients'))->with('filter', 'archived');
    }

}


