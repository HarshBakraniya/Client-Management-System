@extends('layouts.admin')

@section('title', 'Add Client')

@section('content')
<div class="fixed inset-0 z-50 flex items-center justify-center p-4 modal-backdrop">
    <div class="clavio-card max-w-lg w-full p-6 space-y-5 animate-scale-up">
      <div class="flex items-center justify-between pb-3 border-b border-[var(--border-color)]">
        <h3 class="text-lg font-black text-[var(--text-main)]">Add New Client</h3>
        <a href="{{ route('clients.index') }}" class="modal-close-btn text-[var(--text-muted)] hover:text-[var(--text-main)] text-xl font-bold">&times;</a>
      </div>

      <form action="{{ route('clients.store') }}" id="add-client-form" class="space-y-4">
        @csrf
        <div>
          <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Contact Person *</label>
          <input type="text" id="c-name" required placeholder="e.g. Sarah Jenkins" class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold" />
        </div>

        <div>
          <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Company / Organization (Optional)</label>
          <input type="text" id="c-company" placeholder="e.g. Acme Global Holdings" class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Email Address *</label>
            <input type="email" id="c-email" required placeholder="sarah@acme.com" class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold" />
          </div>
          <div>
            <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Phone Number (Optional)</label>
            <input type="text" id="c-phone" placeholder="+1 (555) 000-0000" class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-mono" />
          </div>
        </div>

        <div>
          <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Tax ID / VAT / GSTIN Number (Optional)</label>
          <input type="text" id="c-tax-id" placeholder="e.g. US-EIN-88-3920140 or VAT-EU-99201923" class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-mono font-bold" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Client Category</label>
            <select id="c-type" class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold">
              <option value="Small Business">Small Business</option>
              <option value="Freelance Client">Freelance Client</option>
              <option value="Enterprise">Enterprise</option>
              <option value="Agency">Agency</option>
              <option value="Non-Profit">Non-Profit</option>
            </select>
          </div>
          <div>
            <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Account Status</label>
            <select id="c-status" class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold">
              <option value="active">Active</option>
              <option value="archived">Archived</option>
            </select>
          </div>
        </div>

        <div>
          <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Client Notes</label>
          <textarea id="c-notes" rows="3" placeholder="Key contact context, retainer terms..." class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input"></textarea>
        </div>

        <div class="pt-3 border-t border-[var(--border-color)] flex items-center justify-end gap-3">
          <a href="{{ route('clients.index') }}" type="button" class="modal-close-btn px-4 py-2 text-xs font-bold rounded-xl btn-secondary">Cancel</a>
          <button type="submit" class="px-5 py-2 text-xs font-black rounded-xl btn-primary">Save Client Record</button>
        </div>
      </form>
    </div>
</div>
@endsection

