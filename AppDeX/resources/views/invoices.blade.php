@extends('layouts.app')

@section('content')
@php
    $invoices = $invoices ?? collect();
    $tenants = $tenants ?? collect();
    $count = count($invoices);
@endphp
<div class="space-y-4">
    <!-- Header & Actions -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-lg font-semibold text-slate-900">Invoices Management</h1>
            <p class="text-xs text-slate-500">Showing {{ $count }} records</p>
        </div>
        <div class="flex items-center gap-2">
            <!-- Filters (Visual Only for now) -->
            <div class="flex bg-white border border-gray-200 rounded-full text-xs text-gray-700 shadow-sm overflow-hidden">
                @foreach (['All','Unpaid','Overdue','Paid'] as $filter)
                    <button class="px-3 py-1 hover:bg-gray-100 transition">{{ $filter }}</button>
                @endforeach
            </div>
            <button data-open-modal="invoice-modal" class="inline-flex items-center gap-2 px-3 h-9 rounded bg-gradient-to-r from-[#6da46f] to-[#9ad3a6] text-white text-xs font-semibold shadow hover:shadow-md transition">
                <span class="text-sm">＋</span> Generate Invoice
            </button>
        </div>
    </div>

    <!-- Invoices Table -->
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 font-medium border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3">Invoice #</th>
                        <th class="px-4 py-3">Boarder Name</th>
                        <th class="px-4 py-3">Room</th>
                        <th class="px-4 py-3">Amount</th>
                        <th class="px-4 py-3">Issue Date</th>
                        <th class="px-4 py-3">Due Date</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-slate-800">
                    @forelse ($invoices as $inv)
                        @php
                            // Status Badge Logic
                            $s = strtolower($inv['status']);
                            $badgeClass = match($s) {
                                'paid' => 'bg-green-100 text-green-800 border-green-200',
                                'partial' => 'bg-blue-100 text-blue-800 border-blue-200',
                                'unpaid' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                'overdue' => 'bg-red-100 text-red-800 border-red-200',
                                default => 'bg-gray-100 text-gray-800 border-gray-200',
                            };
                            $canPay = !in_array($s, ['paid', 'cancelled']);
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 font-medium">{{ $inv['number'] }}</td>
                            <td class="px-4 py-3">{{ $inv['boarder'] }}</td>
                            <td class="px-4 py-3">{{ $inv['room'] }}</td>
                            <td class="px-4 py-3">₱{{ number_format($inv['amount'], 2) }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $inv['issue'] }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $inv['due'] }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                                    {{ ucfirst($s) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    @if($canPay)
                                    <button 
                                        onclick="openPaymentModal({{ $inv['id'] }}, {{ $inv['amount'] }}, '{{ $inv['number'] }}')"
                                        class="px-2 py-1 rounded border border-gray-300 text-xs font-medium hover:bg-gray-100 text-slate-700 shadow-sm"
                                        title="Record Payment">
                                        Mark Paid
                                    </button>
                                    @else
                                    <span class="text-xs text-gray-400 italic">No Action</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-gray-500">
                                <p class="text-base font-medium">No invoices found</p>
                                <p class="text-xs mt-1">Generate a new invoice to get started.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Generate Invoice Modal -->
    <div data-modal="invoice-modal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg overflow-hidden border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <h3 class="font-semibold text-slate-800">New Invoice</h3>
                <button data-close-modal="invoice-modal" class="text-gray-400 hover:text-gray-600 transition text-xl">&times;</button>
            </div>
            <form id="createInvoiceForm" onsubmit="event.preventDefault(); createInvoice();">
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">BOARDER</label>
                        <select id="inv_tenant_id" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6da46f] focus:border-[#6da46f]" required>
                            <option value="">Select a boarder...</option>
                            @foreach($tenants as $tenant)
                                <option value="{{ $tenant->id }}">
                                    {{ $tenant->full_name }} ({{ $tenant->room ? $tenant->room->room_number : 'No Room' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">MONTH</label>
                            <select id="inv_month" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6da46f] focus:border-[#6da46f]">
                                @foreach(range(1, 12) as $m)
                                    <option value="{{ $m }}" {{ $m == date('n') ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 10)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">YEAR</label>
                            <input type="number" id="inv_year" value="{{ date('Y') }}" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6da46f] focus:border-[#6da46f]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">DESCRIPTION</label>
                        <input type="text" id="inv_desc" value="Monthly Rent" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6da46f] focus:border-[#6da46f]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">AMOUNT (₱)</label>
                        <input type="number" id="inv_amount" step="0.01" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6da46f] focus:border-[#6da46f]" placeholder="0.00" required>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">DUE DATE</label>
                        <input type="date" id="inv_due_date" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6da46f] focus:border-[#6da46f]" required>
                    </div>
                </div>
                <div class="px-6 py-4 bg-gray-50 flex gap-3">
                    <button type="submit" class="flex-1 py-2.5 rounded-lg bg-[#6da46f] hover:bg-[#5b8e5d] text-white text-sm font-semibold shadow-sm transition">Generate</button>
                    <button type="button" data-close-modal="invoice-modal" class="flex-1 py-2.5 rounded-lg border border-gray-300 bg-white text-slate-700 text-sm font-semibold hover:bg-gray-50 transition">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Record Payment Modal -->
    <div data-modal="payment-modal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg overflow-hidden border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <h3 class="font-semibold text-slate-800">Record Payment</h3>
                <button data-close-modal="payment-modal" class="text-gray-400 hover:text-gray-600 transition text-xl">&times;</button>
            </div>
            <form id="createPaymentForm" onsubmit="event.preventDefault(); createPayment();">
                <input type="hidden" id="pay_invoice_id">
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">INVOICE #</label>
                        <input type="text" id="pay_invoice_number" class="w-full rounded-lg border-gray-300 text-sm bg-gray-100 text-slate-500 cursor-not-allowed" readonly>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">PAYMENT DATE</label>
                        <input type="date" id="pay_date" value="{{ date('Y-m-d') }}" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6da46f] focus:border-[#6da46f]" required>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">METHOD</label>
                        <select id="pay_method" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6da46f] focus:border-[#6da46f]">
                            <option value="cash">Cash</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="gcash">GCash</option>
                            <option value="check">Check</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">AMOUNT PAID (₱)</label>
                        <input type="number" id="pay_amount" step="0.01" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6da46f] focus:border-[#6da46f]" required>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">NOTES (OPTIONAL)</label>
                        <input type="text" id="pay_note" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6da46f] focus:border-[#6da46f]">
                    </div>
                </div>
                <div class="px-6 py-4 bg-gray-50 flex gap-3">
                    <button type="submit" class="flex-1 py-2.5 rounded-lg bg-[#6da46f] hover:bg-[#5b8e5d] text-white text-sm font-semibold shadow-sm transition">Confirm Payment</button>
                    <button type="button" data-close-modal="payment-modal" class="flex-1 py-2.5 rounded-lg border border-gray-300 bg-white text-slate-700 text-sm font-semibold hover:bg-gray-50 transition">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openPaymentModal(invoiceId, amount, invoiceNumber) {
        document.getElementById('pay_invoice_id').value = invoiceId;
        document.getElementById('pay_amount').value = amount;
        document.getElementById('pay_invoice_number').value = invoiceNumber;
        
        const modal = document.querySelector('[data-modal="payment-modal"]');
        if (modal) modal.classList.remove('hidden');
    }

    async function createInvoice() {
        const btn = document.querySelector('#createInvoiceForm button[type="submit"]');
        const originalText = btn.innerText;
        btn.disabled = true;
        btn.innerText = 'Processing...';

        try {
            const data = {
                tenant_id: document.getElementById('inv_tenant_id').value,
                period_month: document.getElementById('inv_month').value,
                period_year: document.getElementById('inv_year').value,
                due_date: document.getElementById('inv_due_date').value,
                status: 'unpaid',
                items: [
                    {
                        description: document.getElementById('inv_desc').value,
                        amount: document.getElementById('inv_amount').value
                    }
                ]
            };

            const response = await fetch('/invoices', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (result.success) {
                alert('Invoice generated successfully!');
                window.location.reload();
            } else {
                alert('Error: ' + (result.message || JSON.stringify(result.errors)));
            }
        } catch (error) {
            console.error(error);
            alert('An error occurred while creating the invoice.');
        } finally {
            btn.disabled = false;
            btn.innerText = originalText;
        }
    }

    async function createPayment() {
        const btn = document.querySelector('#createPaymentForm button[type="submit"]');
        const originalText = btn.innerText;
        btn.disabled = true;
        btn.innerText = 'Processing...';

        try {
            const data = {
                invoice_id: document.getElementById('pay_invoice_id').value,
                amount: document.getElementById('pay_amount').value,
                payment_date: document.getElementById('pay_date').value,
                method: document.getElementById('pay_method').value,
                note: document.getElementById('pay_note').value,
                status: 'completed'
            };

            const response = await fetch('/payments', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (result.success) {
                alert('Payment processed successfully!');
                window.location.reload();
            } else {
                alert('Error: ' + (result.message || JSON.stringify(result.errors)));
            }
        } catch (error) {
            console.error(error);
            alert('An error occurred while processing the payment.');
        } finally {
            btn.disabled = false;
            btn.innerText = originalText;
        }
    }
</script>
@endsection
