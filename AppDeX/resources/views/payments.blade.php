@extends('layouts.app')

@section('content')
@php
    $payments = $payments ?? collect();
    $summary = $summary ?? [
        'total' => 0,
        'total_amount' => 0,
        'avg' => 0,
    ];
@endphp
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h1 class="text-lg font-semibold text-[#1f3b2d]">Payments Record</h1>
        <div class="flex items-center gap-2">
            <div class="flex bg-white border border-gray-200 rounded-full text-xs text-gray-700 shadow-inner overflow-hidden">
                @foreach (['All','Cash','Bank','GCash','PayMaya'] as $filter)
                    <button class="px-3 py-1 hover:bg-gray-100">{{ $filter }}</button>
                @endforeach
            </div>
            <button data-open-modal="payment-modal" class="inline-flex items-center gap-2 px-3 h-9 rounded bg-gradient-to-r from-[#6da46f] to-[#9ad3a6] text-white text-xs font-semibold shadow hover:shadow-md transition">
                <span class="text-sm">＋</span> Record Payment
            </button>
        </div>
    </div>

    <div class="surface-card rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-left text-gray-600">
                        <th class="px-4 py-3 font-semibold">Receipt #</th>
                        <th class="px-4 py-3 font-semibold">Payment Date</th>
                        <th class="px-4 py-3 font-semibold">Boarder</th>
                        <th class="px-4 py-3 font-semibold">Invoice #</th>
                        <th class="px-4 py-3 font-semibold">Amount</th>
                        <th class="px-4 py-3 font-semibold">Method</th>
                        <th class="px-4 py-3 font-semibold">Notes</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($payments as $p)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-800">{{ $p['receipt'] }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $p['date'] }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $p['boarder'] }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $p['invoice'] }}</td>
                            <td class="px-4 py-3 text-gray-700">₱{{ number_format($p['amount'], 0) }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $p['method'] }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $p['notes'] }}</td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <button class="w-8 h-8 rounded border border-gray-200 text-gray-600 hover:bg-gray-100">✏️</button>
                                    <button class="w-8 h-8 rounded border border-gray-200 text-gray-600 hover:bg-gray-100">🗑️</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-400">No payments found. Record your first payment to get started.</td>
                        </tr>
                    @endforelse
                    <tr class="bg-gray-50 font-semibold text-gray-800">
                        <td class="px-4 py-3" colspan="2">TOTAL PAYMENTS: {{ $summary['total'] }}</td>
                        <td class="px-4 py-3" colspan="2">₱{{ number_format($summary['total_amount'], 0) }}</td>
                        <td class="px-4 py-3" colspan="2">AVG: ₱{{ number_format($summary['avg'], 0) }}</td>
                        <td class="px-4 py-3" colspan="2"></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Record Payment Modal -->
    <div data-modal="payment-modal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg border border-gray-200">
            <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200">
                <h3 class="text-sm font-semibold text-gray-800">Record New Payment</h3>
                <button data-close-modal="payment-modal" class="text-gray-400 hover:text-gray-600">✕</button>
            </div>
            <div class="p-4 space-y-3 text-sm">
                <div>
                    <label class="block text-gray-700 mb-1">Select Invoice</label>
                    <input type="text" class="w-full h-10 rounded border border-gray-200 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#6da46f]/40" placeholder="Select invoice">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-gray-700 mb-1">Payment Date</label>
                        <input type="date" class="w-full h-10 rounded border border-gray-200 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#6da46f]/40">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-1">Amount (₱)</label>
                        <input type="number" class="w-full h-10 rounded border border-gray-200 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#6da46f]/40" placeholder="150">
                    </div>
                </div>
                <div>
                    <label class="block text-gray-700 mb-1">Payment Method</label>
                    <input type="text" class="w-full h-10 rounded border border-gray-200 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#6da46f]/40" placeholder="Cash / Bank / GCash / PayMaya">
                </div>
                <div>
                    <label class="block text-gray-700 mb-1">Notes (Optional)</label>
                    <input type="text" class="w-full h-10 rounded border border-gray-200 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#6da46f]/40" placeholder="Additional notes...">
                </div>
            </div>
            <div class="px-4 py-3 border-t border-gray-200 flex gap-3">
                <button class="flex-1 h-10 rounded bg-gradient-to-r from-[#6da46f] to-[#9ad3a6] text-white text-sm font-semibold shadow hover:shadow-md transition">Record Payment</button>
                <button data-close-modal="payment-modal" class="flex-1 h-10 rounded border border-gray-200 text-gray-700 text-sm font-semibold hover:bg-gray-50">Cancel</button>
            </div>
        </div>
    </div>
</div>
@endsection

