<?php

namespace App\Http\Controllers;

use App\Http\Requests\Api\StoreAdvancedPaymentRequest;
use App\Http\Resources\Api\AdvancedPaymentResource;
use App\Models\AdvancedPayment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdvancedPaymentController extends Controller
{
    /**
     * Display a listing of advanced payments
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $query = AdvancedPayment::with(['tenant.room']);

        // Apply filters
        if ($request->has('tenant_id')) {
            $query->where('tenant_id', $request->tenant_id);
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

        // Pagination
        $perPage = $request->get('per_page', 15);
        $payments = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => AdvancedPaymentResource::collection($payments->items()),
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
     * Store a newly created advanced payment
     *
     * @param StoreAdvancedPaymentRequest $request
     * @return JsonResponse
     */
    public function store(StoreAdvancedPaymentRequest $request): JsonResponse
    {
        $paymentData = $request->validated();

        // Generate receipt number if not provided
        if (empty($paymentData['receipt_no'])) {
            $paymentData['receipt_no'] = 'ADV-' . str_pad(AdvancedPayment::count() + 1, 6, '0', STR_PAD_LEFT);
        }

        $payment = AdvancedPayment::create($paymentData);

        // Auto-apply this new credit to existing unpaid invoices
        $unpaidInvoices = \App\Models\Invoice::where('tenant_id', $payment->tenant_id)
            ->whereIn('status', ['unpaid', 'partial', 'overdue'])
            ->orderBy('due_date', 'asc')
            ->get();

        $remainingCredit = $payment->amount;

        foreach ($unpaidInvoices as $invoice) {
            if ($remainingCredit <= 0) break;

            // Calculate how much is still owed on this invoice
            $alreadyPaid = $invoice->payments()->sum('amount');
            $amountDue = $invoice->total_amount_payable - $alreadyPaid;

            if ($amountDue <= 0) continue;

            $toPay = min($remainingCredit, $amountDue);

            // Create Payment
            \App\Models\Payment::create([
                'invoice_id' => $invoice->id,
                'amount' => $toPay,
                'payment_date' => now(),
                'period_month' => $invoice->period_month,
                'method' => 'advanced_payment',
                'receipt_no' => 'ADV-APPLY-' . $payment->id . '-' . time(),
                'note' => 'Applied from Advanced Payment #' . $payment->receipt_no,
                'status' => 'completed'
            ]);

            // Update Invoice Status
            $newPaidTotal = $alreadyPaid + $toPay;
            if ($newPaidTotal >= $invoice->total_amount_payable - 0.01) { // Floating point tolerance
                $invoice->update(['status' => 'paid']);
            } else {
                $invoice->update(['status' => 'partial']);
            }

            $remainingCredit -= $toPay;
        }

        // Update the Advanced Payment usage
        $usedAmount = $payment->amount - $remainingCredit;
        if ($usedAmount > 0) {
            $payment->update(['used_amount' => $usedAmount]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Advanced payment processed successfully',
            'data' => new AdvancedPaymentResource($payment->load(['tenant.room']))
        ], 201);
    }

    /**
     * Display the specified advanced payment
     *
     * @param AdvancedPayment $advancedPayment
     * @return JsonResponse
     */
    public function show(AdvancedPayment $advancedPayment): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => new AdvancedPaymentResource($advancedPayment->load(['tenant.room']))
        ], 200);
    }

    /**
     * Get advanced payment statistics
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function statistics(Request $request): JsonResponse
    {
        $query = AdvancedPayment::query();

        if ($request->has('from_date')) {
            $query->whereDate('payment_date', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->whereDate('payment_date', '<=', $request->to_date);
        }

        $totalAmount = $query->sum('amount');
        $totalCount = $query->count();
        $successfulPayments = $query->where('status', 'completed')->count();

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
    /**
     * Remove the specified advanced payment
     *
     * @param AdvancedPayment $advancedPayment
     * @return JsonResponse
     */
    public function destroy(AdvancedPayment $advancedPayment): JsonResponse
    {
        // 1. Find all payments that were created from this advance
        // We identified them by the receipt number pattern or we can store the link.
        // Pattern: 'ADV-APPLY-' . $payment->id . '-' . time()
        // Ideally, we should have stored 'advanced_payment_id' on the payments table, 
        // but for now we can search by the note or receipt pattern.
        
        $appliedPayments = \App\Models\Payment::where('method', 'advanced_payment')
            ->where('receipt_no', 'LIKE', 'ADV-APPLY-' . $advancedPayment->id . '-%')
            ->get();

        \Illuminate\Support\Facades\DB::transaction(function () use ($advancedPayment, $appliedPayments) {
            // 2. Reverse the payments
            foreach ($appliedPayments as $payment) {
                $invoice = $payment->invoice;
                $payment->delete();
                
                // 3. Update invoice status back to unpaid/partial
                if ($invoice) {
                    $remainingPaid = $invoice->payments()->where('status', 'completed')->sum('amount');
                    $status = $remainingPaid > 0 ? 'partial' : 'unpaid';
                    
                    // Check if overdue
                    if ($status !== 'paid' && $invoice->due_date && \Carbon\Carbon::parse($invoice->due_date)->isPast()) {
                        $status = 'overdue';
                    }
                    
                    $invoice->update(['status' => $status]);
                }
            }

            // 4. Delete the advanced payment record
            $advancedPayment->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'Advanced payment deleted and applied credits reversed successfully'
        ], 200);
    }
}
