<?php

namespace App\Http\Controllers;

use App\Models\File as ClientFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileController extends Controller
{
    public function index(Request $request)
    {
        $query = ClientFile::forUser(auth()->user())->with('client')->latest();

        if ($request->filled('client_id') && $request->client_id !== 'all') {
            $query->where('client_id', $request->client_id);
        }

        $files = $query->with(['client', 'project'])->latest()->get();

        // Group by client
        $grouped = $files->groupBy('client_id')->map(function ($clientFiles) {
            return $clientFiles->groupBy(fn ($f) => $f->project_id ?: 'none');
        });

        // For the filter dropdown
        $clients = auth()->user()->clients()->orderBy('name')->get();

        return view('admin.files.index', compact('files', 'grouped', 'clients'));
    }

    public function create(Request $request)
    {
        $clients = auth()->user()->clients()->where('status', 'active')->get();

        $projects = \App\Models\Project::forUser(auth()->user())
        ->orderBy('title')
        ->get();

        $targetProject = null;
        if ($request->filled('project_id')) {
            $targetProject = \App\Models\Project::forUser(auth()->user())
                ->find($request->project_id);
        }

        return view('admin.files.create', compact('clients','projects','targetProject'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'project_id' => 'nullable|exists:projects,id',
            'file' => 'required|file|mimes:pdf,doc,docx,png,jpg,jpeg,zip|max:10240', // 10MB max
        ]);

        $client = auth()->user()->clients()->findOrFail($validated['client_id']);

        $uploaded = $request->file('file');
        $uuidName = Str::uuid() . '.' . $uploaded->getClientOriginalExtension();

        $uploaded->storeAs("client_files/{$client->id}", $uuidName, 'local');

        $client->files()->create([
            'filename' => $uuidName,
            'project_id' => $validated['project_id'] ?? null,
            'original_name' => $uploaded->getClientOriginalName(),
            'category' => 'other',
            'size' => $uploaded->getSize(),
            'uploaded_by' => auth()->id(),
        ]);

        return redirect()->route('files.index')->with('success', 'File uploaded.');
    }

    public function download(ClientFile $file)
    {
        abort_unless($file->belongsToUser(auth()->user()), 403);

        $path = "client_files/{$file->client_id}/{$file->filename}";

        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path, $file->original_name);
    }

    public function destroy(ClientFile $file)
    {
        abort_unless($file->belongsToUser(auth()->user()), 403);

        Storage::disk('local')->delete("client_files/{$file->client_id}/{$file->filename}");
        $file->delete();

        return redirect()->route('files.index')->with('success', 'File deleted.');
    }
}

