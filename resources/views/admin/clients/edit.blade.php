@extends('layouts.admin')

@section('title', 'Edit Client')

@section('content')
<div class="max-w-xl">
    <h1 class="text-xl font-black text-[var(--text-main)] mb-6">Edit Client</h1>

    <form action="{{ route('clients.update', $client) }}" method="POST" class="clavio-card rounded-2xl p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-bold text-[var(--text-muted)] mb-1.5 uppercase">Name *</label>
            <input type="text" name="name" required value="{{ old('name', $client->name) }}" class="clavio-input w-full px-4 py-2.5 rounded-xl text-sm">
        </div>

        <div>
            <label class="block text-xs font-bold text-[var(--text-muted)] mb-1.5 uppercase">Company</label>
            <input type="text" name="company" value="{{ old('company', $client->company) }}" class="clavio-input w-full px-4 py-2.5 rounded-xl text-sm">
        </div>

        <div>
            <label class="block text-xs font-bold text-[var(--text-muted)] mb-1.5 uppercase">Email *</label>
            <input type="email" name="email" required value="{{ old('email', $client->email) }}" class="clavio-input w-full px-4 py-2.5 rounded-xl text-sm">
        </div>

        <div>
            <label class="block text-xs font-bold text-[var(--text-muted)] mb-1.5 uppercase">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $client->phone) }}" class="clavio-input w-full px-4 py-2.5 rounded-xl text-sm">
        </div>

        <div>
            <label class="block text-xs font-bold text-[var(--text-muted)] mb-1.5 uppercase">Notes</label>
            <textarea name="notes" rows="3" class="clavio-input w-full px-4 py-2.5 rounded-xl text-sm">{{ old('notes', $client->notes) }}</textarea>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary px-6 py-2.5 rounded-xl text-sm font-bold">Update Client</button>
            <a href="{{ route('clients.index') }}" class="px-6 py-2.5 rounded-xl text-sm font-bold text-[var(--text-muted)] border border-[var(--border-color)]">Cancel</a>
        </div>
    </form>
</div>
@endsection
