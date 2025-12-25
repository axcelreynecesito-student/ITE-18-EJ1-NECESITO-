@extends('layouts.app')

@section('content')
<div class="space-y-5">
    <!-- Summary table -->
    <div class="surface-card rounded-lg overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-[#1f3b2d]">Summary Statistics</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="bg-[#0c5b2b] text-white text-left">
                        <th class="px-4 py-3 font-semibold">Metric</th>
                        <th class="px-4 py-3 font-semibold">Current Value</th>
                        <th class="px-4 py-3 font-semibold">Change</th>
                        <th class="px-4 py-3 font-semibold">Trend</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @php
                        $totalBeds = \App\Models\Room::sum('capacity');
                        $occupiedBeds = \App\Models\Tenant::where('active', true)->count();
                        $availableBeds = max(0, $totalBeds - $occupiedBeds);
                        $paidInvoices = \App\Models\Invoice::where('status', 'paid')->count();
                        $rows = [
                            ['Metric' => 'Total Rooms', 'value' => $stats['total_rooms'] ?? 0, 'change' => 0, 'trend' => 'neutral'],
                            ['Metric' => 'Total Beds', 'value' => $totalBeds, 'change' => 0, 'trend' => 'neutral'],
                            ['Metric' => 'Occupied Beds', 'value' => $occupiedBeds, 'change' => 0, 'trend' => 'up'],
                            ['Metric' => 'Available Beds', 'value' => $availableBeds, 'change' => 0, 'trend' => 'down'],
                            ['Metric' => 'Active Boarders', 'value' => $stats['active_tenants'] ?? 0, 'change' => 0, 'trend' => 'up'],
                            ['Metric' => 'Monthly Revenue', 'value' => '₱' . number_format($stats['monthly_revenue'] ?? 0, 2), 'change' => 0, 'trend' => 'up'],
                            ['Metric' => 'Paid Invoices', 'value' => $paidInvoices, 'change' => 0, 'trend' => 'up'],
                            ['Metric' => 'Unpaid Invoices', 'value' => $stats['unpaid_invoices'] ?? 0, 'change' => 0, 'trend' => 'down'],
                        ];
                    @endphp
                    @foreach ($rows as $row)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-[#1f3b2d] font-medium">{{ $row['Metric'] }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $row['value'] }}</td>
                            <td class="px-4 py-3 {{ str_starts_with((string)$row['change'], '+') ? 'text-green-600' : (str_starts_with((string)$row['change'], '-') ? 'text-red-600' : 'text-gray-600') }}">
                                {{ $row['change'] }}
                            </td>
                            <td class="px-4 py-3">
                                @if ($row['trend'] === 'up')
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full border border-green-200 text-green-600">↑</span>
                                @elseif ($row['trend'] === 'down')
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full border border-red-200 text-red-500">↓</span>
                                @else
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full border border-gray-200 text-gray-500">•</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent activity -->
    <div class="surface-card rounded-lg overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-200">
            <h2 class="text-sm font-semibold text-[#1f3b2d]">Recent Activity Log</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-left text-gray-600">
                        <th class="px-4 py-3 font-semibold">Date</th>
                        <th class="px-4 py-3 font-semibold">Time</th>
                        <th class="px-4 py-3 font-semibold">Activity</th>
                        <th class="px-4 py-3 font-semibold">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($recentPayments as $payment)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $payment->payment_date ? $payment->payment_date->format('m/d/Y') : 'N/A' }}</td>
                            <td class="px-4 py-3">{{ $payment->payment_date ? $payment->payment_date->format('h:i A') : '--' }}</td>
                            <td class="px-4 py-3 text-gray-700">Payment received</td>
                            <td class="px-4 py-3 text-gray-700">
                                {{ $payment->invoice && $payment->invoice->tenant ? $payment->invoice->tenant->full_name : 'Unknown' }}
                                - ₱{{ number_format($payment->amount, 2) }}
                                ({{ $payment->receipt_no ?? 'RCP' }})
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-4 text-center text-gray-400">No activity yet</td></tr>
                    @endforelse
                    @forelse($recentTenants as $tenant)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $tenant->created_at ? $tenant->created_at->format('m/d/Y') : 'N/A' }}</td>
                            <td class="px-4 py-3">{{ $tenant->created_at ? $tenant->created_at->format('h:i A') : '--' }}</td>
                            <td class="px-4 py-3 text-gray-700">Boarder registered</td>
                            <td class="px-4 py-3 text-gray-700">
                                {{ $tenant->full_name ?? 'N/A' }} - Room {{ $tenant->room->room_number ?? 'N/A' }}
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-4 text-center text-gray-400">No tenants yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- KPI cards -->
    <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-4">
        @php
            $occupancyRate = 0;
            $totalBeds = \App\Models\Room::sum('capacity');
            if ($totalBeds > 0) {
                $occupied = \App\Models\Tenant::where('active', true)->count();
                $occupancyRate = round(($occupied / $totalBeds) * 100);
            }

            $collectionRate = 0;
            $totalInvoices = \App\Models\Invoice::count();
            if ($totalInvoices > 0) {
                $paid = \App\Models\Invoice::where('status', 'paid')->count();
                $collectionRate = round(($paid / $totalInvoices) * 100);
            }

            $avgRevenue = 0;
            if ($totalBeds > 0) {
                $totalRent = \App\Models\Room::sum('monthly_rent'); // Sum of rent for all rooms (if rent is per room/bed)
                // Assuming monthly_rent in Room model is rent per bed/room.
                // Let's use actual average payment if available or just average rent.
                $avgRevenue = round(\App\Models\Room::avg('monthly_rent'));
            }

            $issues = $stats['unpaid_invoices'] ?? 0;

            $kpis = [
                ['label' => 'Occupancy Rate', 'value' => $occupancyRate . '%', 'color' => 'from-blue-500 to-blue-600', 'icon' => '📦'],
                ['label' => 'Collection Rate', 'value' => $collectionRate . '%', 'color' => 'from-green-500 to-green-600', 'icon' => '💵'],
                ['label' => 'Avg Rent/Unit', 'value' => '₱' . number_format($avgRevenue), 'color' => 'from-purple-500 to-purple-600', 'icon' => '💳'],
                ['label' => 'Overdue Invoices', 'value' => $issues, 'color' => 'from-orange-500 to-orange-600', 'icon' => '🔔'],
            ];
        @endphp
        @foreach ($kpis as $kpi)
            <div class="surface-card rounded-xl p-4 flex items-center gap-3">
                <div class="w-11 h-11 rounded-lg bg-gradient-to-br {{ $kpi['color'] }} text-white flex items-center justify-center text-lg shadow">
                    {{ $kpi['icon'] }}
                </div>
                <div>
                    <div class="text-xs text-gray-500">{{ $kpi['label'] }}</div>
                    <div class="text-xl font-semibold text-[#1f3b2d]">{{ $kpi['value'] }}</div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
