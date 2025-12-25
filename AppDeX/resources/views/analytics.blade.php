@extends('layouts.app')

@section('content')
@php
    $kpis = $kpis ?? [
        ['label' => 'Occupancy Rate', 'value' => '0%', 'sub' => '0 / 0 beds occupied'],
        ['label' => 'Total Revenue', 'value' => '₱0', 'sub' => 'From 0 payments'],
        ['label' => 'Active Boarders', 'value' => '0', 'sub' => 'Out of 0 total'],
        ['label' => 'Collection Rate', 'value' => '0%', 'sub' => '0 / 0 paid'],
    ];
    $financial = $financial ?? [];
    $overdueCount = $overdueCount ?? 0;
@endphp

<div class="space-y-6">
    <h1 class="text-lg font-semibold text-[#1f3b2d]">Analytics & Reports</h1>

    <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-4">
        @foreach ($kpis as $kpi)
            <div class="surface-card rounded-xl p-4">
                <div class="flex items-center justify-between">
                    <div class="text-2xl font-semibold text-[#1f3b2d]">{{ $kpi['value'] }}</div>
                </div>
                <div class="text-sm text-gray-600 mt-2">{{ $kpi['label'] }}</div>
                <div class="text-xs text-gray-500 mt-1">{{ $kpi['sub'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="grid gap-4 xl:grid-cols-2">
        <div class="surface-card rounded-lg p-4">
            <h2 class="text-sm font-semibold text-[#1f3b2d] mb-3">Room Occupancy Distribution</h2>
            <div class="h-64 flex items-center justify-center text-gray-400 text-sm">[Chart Placeholder]</div>
            <div class="flex gap-4 text-xs text-gray-600 mt-4">
                <span class="inline-flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-green-500"></span>Available</span>
                <span class="inline-flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-blue-500"></span>Occupied</span>
            </div>
        </div>
        <div class="surface-card rounded-lg p-4">
            <h2 class="text-sm font-semibold text-[#1f3b2d] mb-3">Revenue Trend</h2>
            <div class="h-64 flex items-center justify-center text-gray-400 text-sm">[Chart Placeholder]</div>
        </div>
    </div>

    <div class="grid gap-4 xl:grid-cols-2">
        <div class="surface-card rounded-lg p-4">
            <h2 class="text-sm font-semibold text-[#1f3b2d] mb-3">Payment Methods Distribution</h2>
            <div class="h-64 flex items-center justify-center text-gray-400 text-sm">[Chart Placeholder]</div>
        </div>
        <div class="surface-card rounded-lg p-4">
            <h2 class="text-sm font-semibold text-[#1f3b2d] mb-3">Invoice Status Overview</h2>
            <div class="h-64 flex items-center justify-center text-gray-400 text-sm">[Chart Placeholder]</div>
        </div>
    </div>

    <div class="surface-card rounded-lg overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-200">
            <h2 class="text-sm font-semibold text-[#1f3b2d]">Financial Summary</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <tbody class="divide-y divide-gray-200">
                    @foreach ($financial as $row)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-700">{{ $row['label'] }}</td>
                            <td class="px-4 py-3 text-right text-gray-800 font-semibold">{{ $row['value'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($overdueCount > 0)
        <div class="px-4 py-4 flex items-start gap-3 text-sm text-gray-700">
            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-amber-100 text-amber-700 text-xs">!</span>
            <div>
                <div class="font-semibold text-[#1f3b2d]">Action Required</div>
                <div class="text-gray-600 text-sm">You have {{ $overdueCount }} overdue invoice{{ $overdueCount > 1 ? 's' : '' }} that need{{ $overdueCount > 1 ? '' : 's' }} attention.</div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

