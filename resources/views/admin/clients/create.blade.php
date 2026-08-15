@extends('layouts.admin')

@section('title', 'Add Client')

@section('content')
<div class="fixed inset-0 z-50 flex items-center justify-center p-4 modal-backdrop">
    <div class="clavio-card max-w-lg w-full p-6 space-y-5 animate-scale-up">
      <div class="flex items-center justify-between pb-3 border-b border-[var(--border-color)]">
        <h3 class="text-lg font-black text-[var(--text-main)]">Add New Client</h3>
        <a href="{{ request('return_url', route('clients.index')) }}" class="modal-close-btn text-[var(--text-muted)] hover:text-[var(--text-main)] text-xl font-bold">&times;</a>
      </div>

      <form action="{{ route('clients.store') }}" method="POST" id="add-client-form" class="space-y-4">
        @csrf
        <div>
          <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Contact Person *</label>
          <input type="text" name="name" id="c-name" required value="{{ old('name') }}" placeholder="e.g. Sarah Jenkins" class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold" />
          @error('name')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
          <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Company / Organization (Optional)</label>
          <input type="text" name="company" value="{{ old('company') }}" id="c-company" placeholder="e.g. Acme Global Holdings" class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input" />
          @error('company')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Email Address *</label>
            <input type="email" name="email" id="c-email" required value="{{ old('email') }}"  placeholder="sarah@acme.com" class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold" />
            @error('email')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Phone Number (Optional)</label>
            <input type="text" name="phone" id="c-phone" placeholder="+1 (555) 000-0000" value="{{ old('phone') }}" class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-mono" />
            @error('phone')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
          </div>
        </div>

        <div>
          <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Tax ID / VAT / GSTIN Number (Optional)</label>
          <input type="text" name="tax_id" value="{{ old('tax_id') }}" id="c-tax-id" placeholder="e.g. US-EIN-88-3920140 or VAT-EU-99201923" class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-mono font-bold" />
          @error('tax_id')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Client Category</label>
            <select id="client_type_select" onchange="toggleCustomType(this.value)"  name="client_type" class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold">
              <option value="">Select type (optional)</option>
              <option value="Freelance Client">Freelance Client</option>
              <option value="Small Business">Small Business</option>
              <option value="Agency">Agency</option>
              <option value="Enterprise">Enterprise</option>
              <option value="__custom">Other (type your own)</option>
          </select>

          <input type="text" id="client_type_custom_input" name="client_type" placeholder="Enter custom category"
                  class="clavio-input w-full px-4 py-2.5 rounded-xl text-sm mt-2 hidden">
          
          <script>
          function toggleCustomType(value) {
              const customInput = document.getElementById('client_type_custom_input');
              const select = document.getElementById('client_type_select');

              if (value === '__custom') {
                  customInput.classList.remove('hidden');
                  customInput.value = '';
                  select.removeAttribute('name'); // select's own value won't be submitted
                  customInput.setAttribute('name', 'client_type'); // custom input becomes the real field
              } else {
                  customInput.classList.add('hidden');
                  select.setAttribute('name', 'client_type'); // select becomes the real field again
                  customInput.removeAttribute('name');
              }
          }
          </script> 
          @error('client_type')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
          </div>

          <div>
            <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Account Status</label>
            <select id="c-status" name="status" class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold">
              <option value="active">Active</option>
              <option value="archived">Archived</option>
            </select>
            @error('status')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
          </div>
        </div>

        <div>
          <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Client Notes</label>
          <textarea id="c-notes" rows="3" name="notes" placeholder="Key contact context, retainer terms..." class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input">{{ old('notes') }}</textarea>
          @error('notes')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="pt-3 border-t border-[var(--border-color)] flex items-center justify-end gap-3">
          <a href="{{ request('return_url', route('clients.index')) }}" class="modal-close-btn px-4 py-2 text-xs font-bold rounded-xl btn-secondary">Cancel</a>
          <button type="submit" class="px-5 py-2 text-xs font-black rounded-xl btn-primary">Save Client Record</button>
        </div>
      </form>
    </div>
</div>
@endsection

