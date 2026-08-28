@extends('layouts.admin')
@section('title', 'Add Invoice')
@section('content')

<div class="fixed inset-0 z-50 flex items-center justify-center p-4 modal-backdrop">
    <div class="clavio-card max-w-2xl w-full p-6 space-y-5 animate-scale-up max-h-[90vh] overflow-y-auto">
      <div class="flex items-center justify-between pb-3 border-b border-[var(--border-color)]">
        <h3 class="text-lg font-black text-[var(--text-main)]">Create Itemized Invoice</h3>
        <a href="{{ request('return_url', route('invoices.index')) }}" class="modal-close-btn text-[var(--text-muted)] hover:text-[var(--text-main)] text-xl font-bold">&times;</a>
      </div>

      <form action="{{ route('invoices.store') }}" method="POST" id="invoice-form" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Select Client *</label>
                @if($targetClient)
                    <input type="text" value="{{ $targetClient->company ?: $targetClient->name }}" readonly disabled
                        class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold opacity-60 cursor-not-allowed">
                    <input type="hidden" id="inv-client" name="client_id" value="{{ $targetClient->id }}">
                @else
                    <select id="inv-client" name="client_id" required class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold">
                        <option value="">Select a client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}"
                                    data-tax-id="{{ $client->tax_id ?? '' }}"
                                    {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                {{ $client->company ? $client->company . ' (' . $client->name . ')' : $client->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                @endif

            </div>

            <div>
                <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Invoice Number</label>
                <input type="text" value="Auto-generated on save (e.g. INV-{{ now()->year }}-004)" readonly disabled
                    class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-mono opacity-60 cursor-not-allowed">
            </div>

            <div>
                <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Project (optional)</label>
                @if($targetProject)
                    <input type="text" value="{{ $targetProject->title }}" readonly disabled
                        class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold opacity-60 cursor-not-allowed">
                    <input type="hidden" name="project_id" value="{{ $targetProject->id }}">
                @else
                    <select id="inv-project" name="project_id" data-current-project="{{ old('project_id') }}" class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold">
                        <option value="">-- None / General Engagement --</option>
                    </select>
                @endif
            </div>

            <div>
                <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">
                    Client Tax ID / VAT Number
                </label>
                <input type="text" id="tax_id_display"
                    value="{{ $targetClient->tax_id ?? '' }}"
                    placeholder="Auto-populated from client profile"
                    readonly 
                    class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-mono font-bold opacity-80">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Issue Date *</label>
                <input type="date" name="issue_date" value="{{ old('issue_date', now()->format('Y-m-d')) }}" required class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-mono">
                @error('issue_date')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Due Date *</label>
                <input type="date" name="due_date" value="{{ old('due_date', now()->addDays(30)->format('Y-m-d')) }}" required class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-mono">
                @error('due_date')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Status</label>
                <select name="status" class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold">
                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="sent" {{ old('status', 'sent') == 'sent' ? 'selected' : '' }}>Sent</option>
                </select>
            </div>
        </div>

        <div class="space-y-2 pt-2 border-t border-[var(--border-color)]">
            <div class="flex items-center justify-between">
                <span class="text-xs font-extrabold uppercase tracking-wider text-[var(--text-main)]">Line Items</span>
                <button type="button" id="add-line-item-btn" class="px-2.5 py-1 text-[11px] font-bold rounded-lg border border-[var(--border-color)] text-[var(--primary-text)] hover:bg-[var(--primary-light)]">
                    + Add Item
                </button>
            </div>
            @error('items')<p class="text-rose-500 text-xs">{{ $message }}</p>@enderror

            <div id="line-items-container" class="space-y-2">
                <div class="line-item-row grid grid-cols-12 gap-2 items-center">
                    <input type="text" name="items[0][description]" placeholder="Description..." class="col-span-6 px-3 py-2 text-xs rounded-xl clavio-input li-desc" required>
                    <input type="number" name="items[0][quantity]" placeholder="Qty" value="1" min="0.01" step="0.01" class="col-span-2 px-2 py-2 text-xs rounded-xl clavio-input font-mono li-qty" required>
                    <input type="number" name="items[0][unit_price]" placeholder="Price" value="0" min="0" step="0.01" class="col-span-3 px-2 py-2 text-xs rounded-xl clavio-input font-mono li-price" required>
                    <button type="button" class="col-span-1 text-rose-500 font-bold hover:bg-rose-500/10 p-1 rounded remove-li-btn">&times;</button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
            <div>
                <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Tax Rate (%)</label>
                <input type="number" name="tax_rate" id="inv-tax" value="{{ old('tax_rate', 8) }}" min="0" max="100" step="0.1" class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-mono">
            </div>
            <div class="flex justify-end pt-2 text-xs">
                <div class="w-64 space-y-1.5 border-t border-[var(--border-color)] pt-3 font-mono text-[var(--text-muted)]">
                    <div class="flex justify-between"><span>Subtotal:</span><span id="preview-subtotal">$0.00</span></div>
                    <div class="flex justify-between"><span>Tax:</span><span id="preview-tax">$0.00</span></div>
                    <div class="flex justify-between font-black text-[var(--text-main)] text-sm border-t border-[var(--border-color)] pt-2">
                        <span>Total:</span><span id="preview-total">$0.00</span>
                    </div>
                </div>
            </div>
        </div>    

        <div>
            <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">
                    Notes
            </label>
            <textarea name="notes" rows="2" class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input resize-none">
                {{ old('notes', 'Thank you for your business. Payment is due by the due date stated above. Please reference the invoice number when making payment.') }}
            </textarea>
        </div>

        <div class="pt-3 border-t border-[var(--border-color)] flex items-center justify-end gap-3">
            <a href="{{ request('return_url', route('invoices.index')) }}" class="px-4 py-2 text-xs font-bold rounded-xl btn-secondary">Cancel</a>
            <button type="submit" class="px-5 py-2 text-xs font-black rounded-xl btn-primary">Issue Invoice</button>
        </div>
    </form>

    </div>
</div>

<script>

    const allProjects = [
            @foreach($projects as $p)
                {
                    id: {{ $p->id }},
                    client_id: {{ $p->client_id }},
                    title: @json($p->title),
                    status: @json($p->status)
                }@if (!$loop->last),@endif
            @endforeach
        ];
    const clientSelect = document.getElementById('inv-client');
    const projectSelect = document.getElementById('inv-project');

    if (clientSelect && clientSelect.tagName === 'SELECT' && projectSelect) {
        function populateProjectsForClient(preselectId = null) {
            const clientId = clientSelect.value;
            const clientProjects = allProjects.filter(p => p.client_id == clientId);
            projectSelect.innerHTML = clientProjects.length === 0
                ? '<option value="">-- No projects for this client --</option>'
                : '<option value="">-- None / General Engagement --</option>' +
                clientProjects.map(p => `<option value="${p.id}">${p.title} (${p.status})</option>`).join('');
            if (preselectId) projectSelect.value = preselectId;
        }
        clientSelect.addEventListener('change', () => populateProjectsForClient());
        if (clientSelect.value) populateProjectsForClient(projectSelect.dataset.currentProject);
    }

    let itemIndex = 1;
    const itemsContainer = document.getElementById('line-items-container');
    document.getElementById('add-line-item-btn').addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'line-item-row grid grid-cols-12 gap-2 items-center';
        row.innerHTML = `
            <input type="text" name="items[${itemIndex}][description]" placeholder="Description..." class="col-span-6 px-3 py-2 text-xs rounded-xl clavio-input li-desc" required>
            <input type="number" name="items[${itemIndex}][quantity]" placeholder="Qty" value="1" min="0.01" step="0.01" class="col-span-2 px-2 py-2 text-xs rounded-xl clavio-input font-mono li-qty" required>
            <input type="number" name="items[${itemIndex}][unit_price]" placeholder="Price" value="0" min="0" step="0.01" class="col-span-3 px-2 py-2 text-xs rounded-xl clavio-input font-mono li-price" required>
            <button type="button" class="col-span-1 text-rose-500 font-bold hover:bg-rose-500/10 p-1 rounded remove-li-btn">&times;</button>
        `;
        itemsContainer.appendChild(row);
        itemIndex++;
        recalcTotals();
    });

    itemsContainer.addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-li-btn')) {
            const rows = itemsContainer.querySelectorAll('.line-item-row');
            if (rows.length > 1) {
                e.target.closest('.line-item-row').remove();
                recalcTotals();
            }
        }
    });

    function recalcTotals() {
        let subtotal = 0;
        itemsContainer.querySelectorAll('.line-item-row').forEach(row => {
            subtotal += (parseFloat(row.querySelector('.li-qty').value) || 0) * (parseFloat(row.querySelector('.li-price').value) || 0);
        });
        const taxAmount = subtotal * ((parseFloat(document.getElementById('inv-tax').value) || 0) / 100);
        document.getElementById('preview-subtotal').textContent = '$' + subtotal.toFixed(2);
        document.getElementById('preview-tax').textContent = '$' + taxAmount.toFixed(2);
        document.getElementById('preview-total').textContent = '$' + (subtotal + taxAmount).toFixed(2);
    }
    document.addEventListener('input', (e) => {
        if (e.target.matches('.li-qty, .li-price, #inv-tax')) recalcTotals();
    });
    recalcTotals();
</script>
@endsection

@push('scripts')
<script>   
    document.addEventListener('DOMContentLoaded', function () {
        const clientSelect = document.getElementById('inv-client');
        const taxInput     = document.getElementById('tax_id_display');

        if (!clientSelect || !taxInput) {
            console.error('Client select or Tax ID input not found');
            return;
        }

        if (clientSelect && clientSelect.tagName === 'SELECT' && taxInput) {
            function fillTaxId() {
                const selected = clientSelect.options[clientSelect.selectedIndex];
                const taxId = selected.getAttribute('data-tax-id') || '';
                taxInput.value = taxId;
                console.log('Selected Tax ID:', taxId); // for debugging
            }
            clientSelect.addEventListener('change', fillTaxId);
        }

        // Fill on page load (if a client is already selected)
        fillTaxId();
    });
</script>
@endpush