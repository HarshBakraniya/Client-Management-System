<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::forUser(auth()->user())->with(['client', 'invoices'])->latest();

        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $projects = $query->get();

        $clients = auth()->user()->clients()->where('status', 'active')->get();

        return view('admin.projects.index', compact('projects','clients'));
    }

    public function create(Request $request)
    {
        $targetClient = null;

        if ($request->filled('client_id')) {
            $targetClient = auth()->user()->clients()->find($request->client_id);
        }

        $clients = $targetClient ? collect() : auth()->user()->clients()->where('status', 'active')->get();

        return view('admin.projects.create', compact('clients', 'targetClient'));

    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'expected_end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:active,on_hold,completed',
        ]);

        $client = auth()->user()->clients()->findOrFail($validated['client_id']);
        $client->projects()->create($validated);

        return redirect()->route('projects.index')->with('success', 'Project created.');
    }

    public function edit(Project $project)
    {
        abort_unless($project->belongsToUser(auth()->user()), 403);

        $clients = auth()->user()->clients()->where('status', 'active')->get();

        return view('admin.projects.edit', compact('project', 'clients'));
    }

    public function update(Request $request, Project $project)
    {
        abort_unless($project->belongsToUser(auth()->user()), 403);

        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'expected_end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:active,on_hold,completed',
        ]);

        auth()->user()->clients()->findOrFail($validated['client_id']); // ownership check on new client_id too
        $project->update($validated);

        return redirect()->route('projects.index')->with('success', 'Project updated.');
    }

    public function destroy(Project $project)
    {
        abort_unless($project->belongsToUser(auth()->user()), 403);

        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted.');
    }
}
