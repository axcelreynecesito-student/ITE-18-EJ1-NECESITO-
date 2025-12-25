<?php

namespace App\Http\Controllers;

use App\Http\Requests\Api\StoreTenantRequest;
use App\Http\Requests\Api\UpdateTenantRequest;
use App\Http\Resources\Api\TenantResource;
use App\Models\Tenant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    /**
     * Display a listing of tenants
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $query = Tenant::with(['room']);

        // Apply filters
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('active')) {
            $query->where('active', $request->boolean('active'));
        }

        if ($request->has('room_id')) {
            $query->where('room_id', $request->room_id);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $tenants = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => TenantResource::collection($tenants->items()),
            'pagination' => [
                'current_page' => $tenants->currentPage(),
                'last_page' => $tenants->lastPage(),
                'per_page' => $tenants->perPage(),
                'total' => $tenants->total(),
                'from' => $tenants->firstItem(),
                'to' => $tenants->lastItem(),
            ]
        ], 200);
    }

    /**
     * Store a newly created tenant
     *
     * @param StoreTenantRequest $request
     * @return JsonResponse
     */
    public function store(StoreTenantRequest $request): JsonResponse
    {
        $tenant = Tenant::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tenant created successfully',
            'data' => new TenantResource($tenant->load('room'))
        ], 201);
    }

    /**
     * Display the specified tenant
     *
     * @param Tenant $tenant
     * @return JsonResponse
     */
    public function show(Tenant $tenant): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => new TenantResource($tenant->load(['room', 'invoices', 'payments']))
        ], 200);
    }

    /**
     * Update the specified tenant
     *
     * @param UpdateTenantRequest $request
     * @param Tenant $tenant
     * @return JsonResponse
     */
    public function update(UpdateTenantRequest $request, Tenant $tenant): JsonResponse
    {
        $tenant->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tenant updated successfully',
            'data' => new TenantResource($tenant->load('room'))
        ], 200);
    }

    /**
     * Remove the specified tenant
     *
     * @param Tenant $tenant
     * @return JsonResponse
     */
    public function destroy(Tenant $tenant): JsonResponse
    {
        // Check if tenant has outstanding invoices
        $outstandingInvoices = $tenant->invoices()
            ->where('status', '!=', 'paid')
            ->exists();

        if ($outstandingInvoices) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete tenant with outstanding invoices'
            ], 422);
        }

        $tenant->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tenant deleted successfully'
        ], 200);
    }

    /**
     * Get tenant's invoices
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function invoices(Request $request): JsonResponse
    {
        $tenantId = $request->user()->id; // Assuming tenant is authenticated
        
        $query = Tenant::findOrFail($tenantId)->invoices()
            ->with(['payments']);

        // Apply filters
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('year')) {
            $query->where('period_year', $request->year);
        }

        if ($request->has('month')) {
            $query->where('period_month', $request->month);
        }

        $perPage = $request->get('per_page', 15);
        $invoices = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $invoices->items(),
            'pagination' => [
                'current_page' => $invoices->currentPage(),
                'last_page' => $invoices->lastPage(),
                'per_page' => $invoices->perPage(),
                'total' => $invoices->total(),
            ]
        ], 200);
    }

    /**
     * Get tenant's payment history
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function payments(Request $request): JsonResponse
    {
        $tenantId = $request->user()->id; // Assuming tenant is authenticated
        
        $query = Tenant::findOrFail($tenantId)->payments()
            ->with(['invoice']);

        // Apply filters
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('method')) {
            $query->where('method', $request->method);
        }

        if ($request->has('from_date')) {
            $query->whereDate('payment_date', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->whereDate('payment_date', '<=', $request->to_date);
        }

        $perPage = $request->get('per_page', 15);
        $payments = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $payments->items(),
            'pagination' => [
                'current_page' => $payments->currentPage(),
                'last_page' => $payments->lastPage(),
                'per_page' => $payments->perPage(),
                'total' => $payments->total(),
            ]
        ], 200);
    }

    /**
     * Display boarders view for web
     *
     * @return \Illuminate\View\View
     */
    public function view()
    {
        $boarders = Tenant::with('room')->get()->map(function ($tenant) {
            return [
                'id' => $tenant->id,
                'name' => $tenant->full_name,
                'email' => $tenant->email ?? 'N/A',
                'phone' => $tenant->phone ?? 'N/A',
                'room' => $tenant->room ? $tenant->room->room_number : 'N/A',
                'bed' => 'N/A', // Bed number not in schema
                'move_in' => $tenant->created_at ? $tenant->created_at->format('m/d/Y') : 'N/A',
                'rent' => $tenant->room ? $tenant->room->monthly_rent : 0,
                'status' => $tenant->active ? 'Active' : 'Inactive',
            ];
        });

        $totals = [
            'count' => $boarders->count(),
            'active' => $boarders->where('status', 'Active')->count(),
            'monthly' => $boarders->where('status', 'Active')->sum('rent'),
        ];

        return view('boarders', compact('boarders', 'totals'));
    }
}