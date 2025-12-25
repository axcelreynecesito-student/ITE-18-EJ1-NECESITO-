@extends('layouts.app')

@section('content')
@php
    $rooms = $rooms ?? collect();
    $totals = $totals ?? [
        'rent_per_bed' => 0,
        'total_beds' => 0,
        'occupied' => 0,
        'available' => 0,
    ];
    $count = count($rooms);
@endphp
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-lg font-semibold text-slate-900">Rooms & Beds Database</h1>
            <p class="text-xs text-slate-500">Showing {{ $count }} rooms</p>
        </div>
        <button data-open-modal="room-modal" class="inline-flex items-center gap-2 px-3 h-9 rounded bg-gradient-to-r from-[#6da46f] to-[#9ad3a6] text-white text-xs font-semibold shadow hover:shadow-md transition">
            <span class="text-sm">＋</span> Add Room
        </button>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 font-medium border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3">Room Number</th>
                        <th class="px-4 py-3">Rent/Bed</th>
                        <th class="px-4 py-3">Total Beds</th>
                        <th class="px-4 py-3">Occupied</th>
                        <th class="px-4 py-3">Available</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Notes</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-slate-800">
                    @forelse ($rooms as $room)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium">{{ $room['number'] }}</td>
                            <td class="px-4 py-3">₱{{ number_format($room['rent_per_bed'], 0) }}</td>
                            <td class="px-4 py-3">{{ $room['total_beds'] }}</td>
                            <td class="px-4 py-3">{{ $room['occupied'] }}</td>
                            <td class="px-4 py-3">{{ $room['available'] }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $statusColor = match($room['status']) {
                                        'Available' => 'bg-green-100 text-green-800 border-green-200',
                                        'Full' => 'bg-red-100 text-red-800 border-red-200',
                                        'Partial' => 'bg-blue-100 text-blue-800 border-blue-200',
                                        default => 'bg-gray-100 text-gray-800 border-gray-200'
                                    };
                                @endphp
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $statusColor }}">
                                    {{ $room['status'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-500">{{ $room['notes'] }}</td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <button class="w-8 h-8 rounded border border-gray-300 text-slate-600 hover:bg-gray-100" title="Edit">✏️</button>
                                    <button class="w-8 h-8 rounded border border-gray-300 text-slate-600 hover:bg-gray-100" title="Delete">🗑️</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-gray-500">
                                <p class="text-base font-medium">No rooms found</p>
                                <p class="text-xs mt-1">Add your first room to get started.</p>
                            </td>
                        </tr>
                    @endforelse
                    <tr class="bg-gray-50 font-semibold text-slate-900 border-t border-gray-200">
                        <td class="px-4 py-3">TOTAL</td>
                        <td class="px-4 py-3">₱{{ number_format($totals['rent_per_bed'], 0) }} (avg)</td>
                        <td class="px-4 py-3">{{ $totals['total_beds'] }}</td>
                        <td class="px-4 py-3">{{ $totals['occupied'] }}</td>
                        <td class="px-4 py-3">{{ $totals['available'] }}</td>
                        <td class="px-4 py-3" colspan="3"></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Room Modal -->
    <div data-modal="room-modal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg overflow-hidden border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <h3 class="font-semibold text-slate-800">Add New Room</h3>
                <button data-close-modal="room-modal" class="text-gray-400 hover:text-gray-600 transition text-xl">&times;</button>
            </div>
            <form id="createRoomForm" onsubmit="event.preventDefault(); createRoom();">
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Room Number</label>
                        <input type="text" id="room_number" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6da46f] focus:border-[#6da46f]" placeholder="e.g., 101" required>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Rent per Bed (₱)</label>
                            <input type="number" id="monthly_rent" step="0.01" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6da46f] focus:border-[#6da46f]" placeholder="e.g., 1500" required>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Total Beds</label>
                            <input type="number" id="capacity" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6da46f] focus:border-[#6da46f]" placeholder="e.g., 4" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Notes</label>
                        <input type="text" id="notes" class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#6da46f] focus:border-[#6da46f]" placeholder="e.g., Ground floor, near entrance">
                    </div>
                </div>
                <div class="px-6 py-4 bg-gray-50 flex gap-3">
                    <button type="submit" class="flex-1 py-2.5 rounded-lg bg-[#6da46f] hover:bg-[#5b8e5d] text-white text-sm font-semibold shadow-sm transition">Add Room</button>
                    <button type="button" data-close-modal="room-modal" class="flex-1 py-2.5 rounded-lg border border-gray-300 bg-white text-slate-700 text-sm font-semibold hover:bg-gray-50 transition">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    async function createRoom() {
        const btn = document.querySelector('#createRoomForm button[type="submit"]');
        const originalText = btn.innerText;
        btn.disabled = true;
        btn.innerText = 'Processing...';

        try {
            const data = {
                room_number: document.getElementById('room_number').value,
                monthly_rent: document.getElementById('monthly_rent').value,
                capacity: document.getElementById('capacity').value,
                notes: document.getElementById('notes').value
            };

            const response = await fetch('/rooms', {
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
                alert('Room created successfully!');
                window.location.reload();
            } else {
                alert('Error: ' + (result.message || JSON.stringify(result.errors)));
            }
        } catch (error) {
            console.error(error);
            alert('An error occurred while creating the room.');
        } finally {
            btn.disabled = false;
            btn.innerText = originalText;
        }
    }
</script>
@endsection