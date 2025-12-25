<?php

namespace App\Http\Controllers;

use App\Http\Requests\Api\StoreInvoiceRequest;
use App\Http\Requests\Api\UpdateInvoiceRequest;
use App\Http\Resources\Api\InvoiceResource;
use App\Models\Invoice;
use App\Models\Tenant;
use App\Models\AdvancedPayment;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Mail;
use App\Mail\InvoiceGenerated;

class InvoiceController extends Controller
{
    /**
     * Display a listing of invoices
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $query = Invoice::with(['tenant.room', 'payments']);

        // Apply filters
        if ($request->has('tenant_id')) {
            $query->where('tenant_id', $request->tenant_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('year')) {
            $query->where('period_year', $request->year);
        }

        if ($request->has('month')) {
            $query->where('period_month', $request->month);
        }

        if ($request->has('overdue')) {
            $query->where('due_date', '<', now())
                  ->where('status', '!=', 'paid');
        }

        // Order by newest first
        $query->orderBy('created_at', 'desc');

        // Pagination
        $perPage = $request->get('per_page', 15);
        $invoices = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => InvoiceResource::collection($invoices->items()),
            'pagination' => [
                'current_page' => $invoices->currentPage(),
                'last_page' => $invoices->lastPage(),
                'per_page' => $invoices->perPage(),
                'total' => $invoices->total(),
                'from' => $invoices->firstItem(),
                'to' => $invoices->lastItem(),
            ]
        ], 200);
    }

    /**
     * Store a newly created invoice
     *
     * @param StoreInvoiceRequest $request
     * @return JsonResponse
     */
    public function store(StoreInvoiceRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();

            $invoiceData = $request->validated();
            
            // Check for existing invoice
            $exists = Invoice::where('tenant_id', $invoiceData['tenant_id'])
                ->where('period_month', $invoiceData['period_month'])
                ->where('period_year', $invoiceData['period_year'])
                ->exists();

            if ($exists) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'An invoice for this boarder and period already exists.'
                ], 422);
            }

            $items = $invoiceData['items'] ?? [];
            unset($invoiceData['items']);

            // Calculate total amount
            $totalAmount = collect($items)->sum('amount');
            $invoiceData['total_amount'] = $totalAmount;
            $invoiceData['total_amount_payable'] = $totalAmount;

            $invoice = Invoice::create($invoiceData);

            // Create invoice items
            foreach ($items as $item) {
                $invoice->items()->create([
                    'description' => $item['description'],
                    'amount' => $item['amount'],
                ]);
            }

            // Auto-apply Advanced Payments
            $remainingToPay = $totalAmount;
            
            // Get available advanced payments (amount > used_amount)
            $advancedPayments = AdvancedPayment::where('tenant_id', $invoice->tenant_id)
                ->where('status', 'completed')
                ->whereColumn('amount', '>', 'used_amount')
                ->orderBy('created_at', 'asc') // Oldest first
                ->get();

            foreach ($advancedPayments as $advPayment) {
                if ($remainingToPay <= 0) break;

                $available = $advPayment->amount - $advPayment->used_amount;
                $toApply = min($available, $remainingToPay);

                // Create Payment
                Payment::create([
                    'invoice_id' => $invoice->id,
                    'amount' => $toApply,
                    'payment_date' => now(),
                    'period_month' => $invoice->period_month,
                    'method' => 'advanced_payment',
                    'receipt_no' => 'ADV-APPLY-' . $advPayment->id . '-' . time(),
                    'note' => 'Applied from Advanced Payment #' . $advPayment->receipt_no,
                    'status' => 'completed'
                ]);

                // Update Advanced Payment
                $advPayment->increment('used_amount', $toApply);

                $remainingToPay -= $toApply;
            }

            // Update Invoice Status if fully paid
            if ($remainingToPay <= 0) {
                $invoice->update(['status' => 'paid']);
            } elseif ($remainingToPay < $totalAmount) {
                $invoice->update(['status' => 'partial']);
            }

            DB::commit();

            // Send Email Notification
            if ($invoice->tenant && $invoice->tenant->email) {
                try {
                    Mail::to($invoice->tenant->email)->send(new InvoiceGenerated($invoice));
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Failed to send invoice email: ' . $e->getMessage());
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Invoice created successfully',
                'data' => new InvoiceResource($invoice->load(['tenant.room', 'items']))
            ], 201);


        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create invoice',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified invoice
     *
     * @param Invoice $invoice
     * @return JsonResponse
     */
    public function show(Invoice $invoice): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => new InvoiceResource($invoice->load(['tenant.room', 'payments', 'items']))
        ], 200);
    }

    /**
     * Update the specified invoice
     *
     * @param UpdateInvoiceRequest $request
     * @param Invoice $invoice
     * @return JsonResponse
     */
    public function update(UpdateInvoiceRequest $request, Invoice $invoice): JsonResponse
    {
        try {
            DB::beginTransaction();

            $invoiceData = $request->validated();
            
            if (isset($invoiceData['items'])) {
                $items = $invoiceData['items'];
                unset($invoiceData['items']);

                // Recalculate total amount based on provided items
                $totalAmount = collect($items)->sum('amount');
                $invoiceData['total_amount'] = $totalAmount;
                $invoiceData['total_amount_payable'] = $totalAmount;

                // Replace items
                $invoice->items()->delete();
                foreach ($items as $item) {
                    $invoice->items()->create([
                        'description' => $item['description'],
                        'amount' => $item['amount'],
                    ]);
                }
            }

            $invoice->update($invoiceData);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Invoice updated successfully',
                'data' => new InvoiceResource($invoice->load(['tenant.room', 'items']))
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update invoice',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified invoice
     *
     * @param Invoice $invoice
     * @return JsonResponse
     */
    public function destroy(Invoice $invoice): JsonResponse
    {
        // Check if invoice has payments
        if ($invoice->payments()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete invoice with existing payments'
            ], 422);
        }

        $invoice->items()->delete(); // Delete items first
        $invoice->delete();

        return response()->json([
            'success' => true,
            'message' => 'Invoice deleted successfully'
        ], 200);
    }

    /**
     * Get invoice items
     *
     * @param Invoice $invoice
     * @return JsonResponse
     */
    public function items(Invoice $invoice): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $invoice->items,
        ], 200);
    }

    /**
     * Get overdue invoices
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function overdue(Request $request): JsonResponse
    {
        $query = Invoice::with(['tenant.room'])
            ->where('due_date', '<', now())
            ->where('status', '!=', 'paid');

        if ($request->has('tenant_id')) {
            $query->where('tenant_id', $request->tenant_id);
        }

        $perPage = $request->get('per_page', 15);
        $invoices = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => InvoiceResource::collection($invoices->items()),
            'pagination' => [
                'current_page' => $invoices->currentPage(),
                'last_page' => $invoices->lastPage(),
                'per_page' => $invoices->perPage(),
                'total' => $invoices->total(),
            ]
        ], 200);
    }

    /**
     * Display invoices view for web
     *
     * @return \Illuminate\View\View
     */
    public function view()
    {
        // Get ALL invoices - no filters, including paid ones
        $invoices = Invoice::with(['tenant.room'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($invoice) {
                // Preserve the actual status from database
                $status = $invoice->status;
                
                // Only override to 'overdue' if not already paid/partial and past due date
                if (!in_array($status, ['paid', 'partial']) && $invoice->due_date && $invoice->due_date < now()) {
                    $status = 'overdue';
                }

                return [
                    'id' => $invoice->id,
                    'number' => 'INV-' . str_pad($invoice->id, 6, '0', STR_PAD_LEFT),
                    'boarder' => $invoice->tenant ? $invoice->tenant->full_name : 'N/A',
                    'room' => $invoice->tenant && $invoice->tenant->room ? $invoice->tenant->room->room_number : 'N/A',
                    'amount' => $invoice->total_amount_payable ?? $invoice->total_amount,
                    'issue' => $invoice->created_at ? $invoice->created_at->format('m/d/Y') : 'N/A',
                    'due' => $invoice->due_date ? $invoice->due_date->format('m/d/Y') : 'N/A',
                    'status' => $status,
                ];
            });

        $summary = [
            'total' => $invoices->count(),
            'total_amount' => $invoices->sum('amount'),
            'unpaid' => $invoices->whereNotIn('status', ['paid', 'partial'])->count(),
            'paid' => $invoices->whereIn('status', ['paid', 'partial'])->count(),
        ];

        $tenants = Tenant::all();

        \Log::info('InvoiceController::view - Returning ' . $invoices->count() . ' invoices.');

        return view('invoices', compact('invoices', 'summary', 'tenants'));
    }
}
