@extends('layouts.app')

@section('content')
@php
    $boarders = $boarders ?? collect();
    $totals = $totals ?? [
        'count' => 0,
        'active' => 0,
        'monthly' => 0,
    ];
    $count = count($boarders);
    // We need rooms for the dropdown
    $rooms = \App\Models\Room::all();
@endphp
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-lg font-semibold text-slate-900">Boarders Database</h1>
            <p class="text-xs text-slate-500">Showing {{ $count }} boarders</p>
        </div>
        <button data-open-modal="boarder-modal" class="inline-flex items-center gap-2 px-3 h-9 rounded bg-gradient-to-r from-[#6da46f] to-[#9ad3a6] text-white text-xs font-semibold shadow hover:shadow-md transition">
            <span class="text-sm">＋</span> Add Boarder
        </button>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 font-medium border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3">Boarder Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Room</th>
                        <th class="px-4 py-3">Move-In Date</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-slate-800">
                    @forelse ($boarders as $b)
                        <tr class="hover:bg-gray-50 transition-colors" 
                            data-id="{{ $b['id'] }}"
                            data-name="{{ $b['name'] }}"
                            data-email="{{ $b['email'] }}"
                            data-phone="{{ $b['phone'] }}"
                            data-active="{{ $b['status'] === 'Active' ? '1' : '0' }}">
                            <td class="px-4 py-3 font-medium">{{ $b['name'] }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $b['email'] }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $b['phone'] }}</td>
                            <td class="px-4 py-3">{{ $b['room'] }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $b['move_in'] }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $statusColor = $b['status'] === 'Active'
                                        ? 'bg-green-100 text-green-800 border-green-200'
                                        : 'bg-red-100 text-red-800 border-red-200';
                                @endphp
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $statusColor }}">
                                    {{ $b['status'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <button class="edit-boarder-btn w-8 h-8 rounded border border-gray-300 text-slate-600 hover:bg-gray-100" title="Edit">✏️</button>
                                    <button class="w-8 h-8 rounded border border-gray-300 text-slate-600 hover:bg-gray-100" title="Delete">🗑️</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-gray-500">
                                <p class="text-base font-medium">No boarders found</p>
                                <p class="text-xs mt-1">Register your first boarder to get started.</p>
                            </td>
                        </tr>
                    @endforelse
                    <tr class="bg-gray-50 font-semibold text-slate-900 border-t border-gray-200">
                        <td class="px-4 py-3">TOTAL: {{ $totals['count'] }}</td>
                        <td class="px-4 py-3" colspan="4">ACTIVE: {{ $totals['active'] }}</td>
                        <td class="px-4 py-3" colspan="2">EST. MONTHLY REVENUE: ₱{{ number_format($totals['monthly'], 0) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Boarder Modal -->
    <div data-modal="boarder-modal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg overflow-hidden border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <h3 class="font-semibold text-slate-800">Register New Boarder</h3>
                <button data-close-modal="boarder-modal" class="text-gray-400 hover:text-gray-600 transition text-xl">&times;</button>
            </div>
            <form id="createTenantForm" onsubmit="event.preventDefault(); createTenant();">
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Full Name</label>
                        <input type="text" id="t_name" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6da46f] focus:border-[#6da46f]" placeholder="John Doe" required>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email</label>
                            <input type="email" id="t_email" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6da46f] focus:border-[#6da46f]" placeholder="john@email.com">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Phone</label>
                            <input type="text" id="t_phone" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6da46f] focus:border-[#6da46f]" placeholder="0912...">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Assign Room</label>
                        <select id="t_room_id" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6da46f] focus:border-[#6da46f]" required>
                            <option value="">Select a room...</option>
                            @foreach($rooms as $room)
                                @php
                                    $occ = $room->tenants()->where('active', true)->count();
                                    $isFull = $occ >= $room->capacity;
                                @endphp
                                <option value="{{ $room->id }}" {{ $isFull ? 'disabled' : '' }}>
                                    Room {{ $room->room_number }} ({{ $occ }}/{{ $room->capacity }} beds) {{ $isFull ? '- FULL' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="px-6 py-4 bg-gray-50 flex gap-3">
                    <button type="submit" class="flex-1 py-2.5 rounded-lg bg-[#6da46f] hover:bg-[#5b8e5d] text-white text-sm font-semibold shadow-sm transition">Register</button>
                    <button type="button" data-close-modal="boarder-modal" class="flex-1 py-2.5 rounded-lg border border-gray-300 bg-white text-slate-700 text-sm font-semibold hover:bg-gray-50 transition">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    async function createTenant() {
        const btn = document.querySelector('#createTenantForm button[type="submit"]');
        const originalText = btn.innerText;
        btn.disabled = true;
        btn.innerText = 'Processing...';

        try {
            const data = {
                full_name: document.getElementById('t_name').value,
                email: document.getElementById('t_email').value,
                phone: document.getElementById('t_phone').value,
                room_id: document.getElementById('t_room_id').value,
                status: 'active',
                active: true
            };

            const response = await fetch('/tenants', {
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
                alert('Boarder registered successfully!');
                window.location.reload();
            } else {
                alert('Error: ' + (result.message || JSON.stringify(result.errors)));
            }
        } catch (error) {
            console.error(error);
            alert('An error occurred while registering the boarder.');
        } finally {
            btn.disabled = false;
            btn.innerText = originalText;
        }
    }
</script>
@endsection