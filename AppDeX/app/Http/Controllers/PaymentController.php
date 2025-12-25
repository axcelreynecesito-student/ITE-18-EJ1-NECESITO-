<?php

namespace App\Http\Controllers;

use App\Http\Requests\Api\StorePaymentRequest;
use App\Http\Requests\Api\UpdatePaymentStatusRequest;
use App\Http\Resources\Api\PaymentResource;
use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Display a listing of payments
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $query = Payment::with(['invoice.tenant.room']);

        // Apply filters
        if ($request->has('tenant_id')) {
            $query->whereHas('invoice', function ($q) use ($request) {
                $q->where('tenant_id', $request->tenant_id);
            });
        }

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

        // Order by latest first
        $query->orderBy('payment_date', 'desc')
              ->orderBy('created_at', 'desc');

        // Pagination
        $perPage = $request->get('per_page', 15);
        $payments = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => PaymentResource::collection($payments->items()),
            'pagination' => [
                'current_page' => $payments->currentPage(),
                'last_page' => $payments->lastPage(),
                'per_page' => $payments->perPage(),
                'total' => $payments->total(),
                'from' => $payments->firstItem(),
                'to' => $payments->lastItem(),
            ]
        ], 200);
    }

    /**
     * Store a newly created payment
     *
     * @param StorePaymentRequest $request
     * @return JsonResponse
     */
    public function store(StorePaymentRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();

            $paymentData = $request->validated();
            
            // Default status to 'completed' if not provided
            if (!isset($paymentData['status'])) {
                $paymentData['status'] = 'completed';
            }

            $invoice = Invoice::findOrFail($paymentData['invoice_id']);

            // Auto-calculate period_month from payment_date if not provided
            if (empty($paymentData['period_month']) && !empty($paymentData['payment_date'])) {
                $paymentDate = \Carbon\Carbon::parse($paymentData['payment_date']);
                $paymentData['period_month'] = $paymentDate->month;
            }

            // Calculate total paid amount so far (only from completed payments)
            $existingPaid = $invoice->payments()
                ->where('status', 'completed')
                ->sum('amount');
            
            $remainingBalance = $invoice->total_amount_payable - $existingPaid;

            // Check if payment amount exceeds remaining balance
            // Only check if we are making a completed payment
            if ($paymentData['status'] === 'completed' && $paymentData['amount'] > $remainingBalance) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Payment amount exceeds remaining balance',
                    'remaining_balance' => number_format($remainingBalance, 2)
                ], 422);
            }

            // Generate receipt number if not provided
            if (empty($paymentData['receipt_no'])) {
                // Get the last payment to determine the next receipt number
                $lastPayment = Payment::latest('id')->first();
                $nextId = $lastPayment ? $lastPayment->id + 1 : 1;
                $paymentData['receipt_no'] = 'RCP-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);
            }

            // Create the payment
            $payment = Payment::create($paymentData);

            // Update Invoice Status if payment is completed
            if ($paymentData['status'] === 'completed') {
                // Recalculate total paid including the new payment
                $newTotalPaid = $existingPaid + $paymentData['amount'];

                $invoiceStatus = 'unpaid';
                if ($newTotalPaid >= $invoice->total_amount_payable) {
                    // Fully paid
                    $invoiceStatus = 'paid';
                } elseif ($newTotalPaid > 0) {
                    // Partially paid
                    $invoiceStatus = 'partial';
                }

                // Also check if overdue (but only if not fully paid)
                // Note: If it's partial, it can still be overdue if due date passed
                if ($invoiceStatus !== 'paid' && $invoice->due_date && \Carbon\Carbon::parse($invoice->due_date)->isPast()) {
                    $invoiceStatus = 'overdue';
                }

                // Update invoice status
                $invoice->update(['status' => $invoiceStatus]);
            }

            DB::commit();

            // Reload payment with relationships
            $payment->refresh();
            $payment->load(['invoice.tenant.room']);

            return response()->json([
                'success' => true,
                'message' => 'Payment processed successfully',
                'data' => new PaymentResource($payment)
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to process payment',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified payment
     *
     * @param Payment $payment
     * @return JsonResponse
     */
    public function show(Payment $payment): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => new PaymentResource($payment->load(['invoice.tenant.room']))
        ], 200);
    }

    /**
     * Update the specified payment
     *
     * @param \App\Http\Requests\Api\UpdatePaymentRequest $request
     * @param Payment $payment
     * @return JsonResponse
     */
    public function update(\App\Http\Requests\Api\UpdatePaymentRequest $request, Payment $payment): JsonResponse
    {
        try {
            DB::beginTransaction();

            $paymentData = $request->validated();
            
            // If amount changed, we might need to adjust invoice status logic, 
            // but for simplicity we will just update the record for now.
            // A robust system would recalculate invoice totals.
            
            $payment->update($paymentData);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Payment updated successfully',
                'data' => new PaymentResource($payment->load(['invoice.tenant.room']))
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update payment',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update payment status
     *
     * @param UpdatePaymentStatusRequest $request
     * @param Payment $payment
     * @return JsonResponse
     */
    public function updateStatus(UpdatePaymentStatusRequest $request, Payment $payment): JsonResponse
    {
        $payment->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Payment status updated successfully',
            'data' => new PaymentResource($payment->load(['invoice.tenant.room']))
        ], 200);
    }

    /**
     * Get overdue payments
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function overdue(Request $request): JsonResponse
    {
        $query = Payment::with(['invoice.tenant.room'])
            ->whereHas('invoice', function ($q) {
                $q->where('due_date', '<', now())
                  ->where('status', '!=', 'paid');
            });

        if ($request->has('tenant_id')) {
            $query->whereHas('invoice', function ($q) use ($request) {
                $q->where('tenant_id', $request->tenant_id);
            });
        }

        $perPage = $request->get('per_page', 15);
        $payments = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => PaymentResource::collection($payments->items()),
            'pagination' => [
                'current_page' => $payments->currentPage(),
                'last_page' => $payments->lastPage(),
                'per_page' => $payments->perPage(),
                'total' => $payments->total(),
            ]
        ], 200);
    }

    /**
     * Get payment statistics
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function statistics(Request $request): JsonResponse
    {
        $query = Payment::query();

        if ($request->has('from_date')) {
            $query->whereDate('payment_date', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->whereDate('payment_date', '<=', $request->to_date);
        }

        $totalAmount = $query->sum('amount');
        $totalCount = $query->count();
        $successfulPayments = $query->where('status', 'completed')->count();
        $pendingPayments = $query->where('status', 'pending')->count();

        // Payment methods breakdown
        $methodsBreakdown = $query->selectRaw('method, COUNT(*) as count, SUM(amount) as total')
            ->groupBy('method')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'total_amount' => number_format($totalAmount, 2),
                'total_count' => $totalCount,
                'successful_payments' => $successfulPayments,
                'pending_payments' => $pendingPayments,
                'success_rate' => $totalCount > 0 ? round(($successfulPayments / $totalCount) * 100, 2) : 0,
                'methods_breakdown' => $methodsBreakdown->map(function ($item) {
                    return [
                        'method' => $item->method,
                        'count' => $item->count,
                        'total_amount' => number_format($item->total, 2),
                    ];
                })
            ]
        ], 200);
    }

    /**
     * Display payments view for web
     *
     * @return \Illuminate\View\View
     */
    public function view()
    {
        // Get all payments, ordered by most recent first
        // No filters applied - show all payments including newly created ones
        $payments = Payment::with(['invoice.tenant.room'])
            ->orderBy('payment_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($payment) {
                return [
                    'id' => $payment->id,
                    'receipt' => $payment->receipt_no ?? 'RCP-' . str_pad($payment->id, 6, '0', STR_PAD_LEFT),
                    'date' => $payment->payment_date ? $payment->payment_date->format('m/d/Y') : 'N/A',
                    'boarder' => $payment->invoice && $payment->invoice->tenant ? $payment->invoice->tenant->full_name : 'N/A',
                    'invoice' => $payment->invoice ? ('INV-' . str_pad($payment->invoice->id, 6, '0', STR_PAD_LEFT)) : 'N/A',
                    'amount' => $payment->amount,
                    'method' => ucfirst($payment->method ?? 'Cash'),
                    'notes' => $payment->note ?? '-',
                ];
            });

        $summary = [
            'total' => $payments->count(),
            'total_amount' => $payments->sum('amount'),
            'avg' => $payments->count() > 0 ? round($payments->avg('amount'), 0) : 0,
        ];

        return view('payments', compact('payments', 'summary'));
    /**
     * Remove the specified payment
     *
     * @param Payment $payment
     * @return JsonResponse
     */
    public function destroy(Payment $payment): JsonResponse
    {
        // 1. Get the invoice before deleting payment
        $invoice = $payment->invoice;

        DB::transaction(function () use ($payment, $invoice) {
            // 2. Delete the payment
            $payment->delete();

            // 3. Update invoice status
            if ($invoice) {
                // Recalculate total paid (excluding the deleted one)
                $remainingPaid = $invoice->payments()->where('status', 'completed')->sum('amount');
                
                $status = 'unpaid';
                if ($remainingPaid >= $invoice->total_amount_payable) {
                    $status = 'paid';
                } elseif ($remainingPaid > 0) {
                    $status = 'partial';
                }

                // Check if overdue
                if ($status !== 'paid' && $invoice->due_date && \Carbon\Carbon::parse($invoice->due_date)->isPast()) {
                    $status = 'overdue';
                }

                $invoice->update(['status' => $status]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Payment deleted successfully'
        ], 200);
    }
}
