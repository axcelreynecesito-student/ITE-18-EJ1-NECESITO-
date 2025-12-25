<?php

namespace App\Http\Controllers;

use App\Http\Requests\Api\StoreRoomRequest;
use App\Http\Requests\Api\UpdateRoomRequest;
use App\Http\Resources\Api\RoomResource;
use App\Models\Room;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /**
     * Display a listing of rooms
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $query = Room::with(['tenants']);

        // Apply filters
        if ($request->has('available_only') && $request->boolean('available_only')) {
            $query->whereDoesntHave('tenants', function ($q) {
                $q->where('active', true);
            });
        }

        if ($request->has('min_rent')) {
            $query->where('monthly_rent', '>=', $request->min_rent);
        }

        if ($request->has('max_rent')) {
            $query->where('monthly_rent', '<=', $request->max_rent);
        }

        if ($request->has('capacity')) {
            $query->where('capacity', '>=', $request->capacity);
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $rooms = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => RoomResource::collection($rooms->items()),
            'pagination' => [
                'current_page' => $rooms->currentPage(),
                'last_page' => $rooms->lastPage(),
                'per_page' => $rooms->perPage(),
                'total' => $rooms->total(),
                'from' => $rooms->firstItem(),
                'to' => $rooms->lastItem(),
            ]
        ], 200);
    }

    /**
     * Store a newly created room
     *
     * @param StoreRoomRequest $request
     * @return JsonResponse
     */
    public function store(StoreRoomRequest $request): JsonResponse
    {
        $room = Room::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Room created successfully',
            'data' => new RoomResource($room->load('tenants'))
        ], 201);
    }

    /**
     * Display the specified room
     *
     * @param Room $room
     * @return JsonResponse
     */
    public function show(Room $room): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => new RoomResource($room->load('tenants'))
        ], 200);
    }

    /**
     * Update the specified room
     *
     * @param UpdateRoomRequest $request
     * @param Room $room
     * @return JsonResponse
     */
    public function update(UpdateRoomRequest $request, Room $room): JsonResponse
    {
        $room->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Room updated successfully',
            'data' => new RoomResource($room->load('tenants'))
        ], 200);
    }

    /**
     * Remove the specified room
     *
     * @param Room $room
     * @return JsonResponse
     */
    public function destroy(Room $room): JsonResponse
    {
        // Check if room has active tenants
        if ($room->tenants()->where('active', true)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete room with active tenants'
            ], 422);
        }

        $room->delete();

        return response()->json([
            'success' => true,
            'message' => 'Room deleted successfully'
        ], 200);
    }

    /**
     * Get available rooms
     *
     * @return JsonResponse
     */
    public function available(): JsonResponse
    {
        $rooms = Room::withCount(['tenants' => function ($query) {
            $query->where('active', true);
        }])->get()->filter(function ($room) {
            return $room->tenants_count < $room->capacity;
        })->values();

        return response()->json([
            'success' => true,
            'data' => RoomResource::collection($rooms)
        ], 200);
    }

    /**
     * Get room occupancy details
     *
     * @param Room $room
     * @return JsonResponse
     */
    public function occupancy(Room $room): JsonResponse
    {
        $activeTenants = $room->tenants()->where('active', true)->get();
        $totalCapacity = $room->capacity;
        $currentOccupancy = $activeTenants->count();
        $availableSpots = $totalCapacity - $currentOccupancy;

        return response()->json([
            'success' => true,
            'data' => [
                'room' => new RoomResource($room),
                'occupancy' => [
                    'total_capacity' => $totalCapacity,
                    'current_occupancy' => $currentOccupancy,
                    'available_spots' => $availableSpots,
                    'occupancy_percentage' => $totalCapacity > 0 ? round(($currentOccupancy / $totalCapacity) * 100, 2) : 0,
                ],
                'tenants' => $activeTenants->map(function ($tenant) {
                    return [
                        'id' => $tenant->id,
                        'full_name' => $tenant->full_name,
                        'email' => $tenant->email,
                        'phone' => $tenant->phone,
                        'status' => $tenant->status,
                    ];
                })
            ]
        ], 200);
    }

    /**
     * Display rooms view for web
     *
     * @return \Illuminate\View\View
     */
    public function view()
    {
        $rooms = Room::withCount(['tenants' => function ($query) {
            $query->where('active', true);
        }])->get()->map(function ($room) {
            $occupied = $room->tenants_count;
            $available = max(0, $room->capacity - $occupied);
            
            $status = 'Available';
            if ($occupied == 0) {
                $status = 'Available';
            } elseif ($occupied >= $room->capacity) {
                $status = 'Full';
            } else {
                $status = 'Partial';
            }

            return [
                'id' => $room->id,
                'number' => $room->room_number,
                'rent_per_bed' => $room->monthly_rent,
                'total_beds' => $room->capacity,
                'occupied' => $occupied,
                'available' => $available,
                'status' => $status,
                'notes' => $room->notes ?? '',
            ];
        });

        $totals = [
            'rent_per_bed' => $rooms->count() > 0 ? round($rooms->avg('rent_per_bed'), 0) : 0,
            'total_beds' => $rooms->sum('total_beds'),
            'occupied' => $rooms->sum('occupied'),
            'available' => $rooms->sum('available'),
        ];

        return view('rooms', compact('rooms', 'totals'));
    }
}