<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Tenant;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\AdvancedPayment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard view
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        try {
            // Basic counts
            $totalRooms = Room::count();
            $totalTenants = Tenant::count();
            $activeTenants = Tenant::where('active', true)->count();
            $availableRooms = Room::whereDoesntHave('tenants', function ($query) {
                $query->where('active', true);
            })->count();

            // Financial statistics
            $totalInvoices = Invoice::count();
            $paidInvoices = Invoice::where('status', 'paid')->count();
            $pendingInvoices = Invoice::where('status', 'pending')->count();
            $overdueInvoices = Invoice::where('due_date', '<', now())
                ->where('status', '!=', 'paid')
                ->count();

            // Revenue statistics
            $totalRevenue = Payment::where('status', 'completed')->sum('amount');
            $monthlyRevenue = Payment::where('status', 'completed')
                ->whereMonth('payment_date', now()->month)
                ->whereYear('payment_date', now()->year)
                ->sum('amount');

            // Recent tenants
            $recentTenants = Tenant::with('room')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            // Recent payments
            $recentPayments = Payment::with(['invoice.tenant'])
                ->where('status', 'completed')
                ->orderBy('payment_date', 'desc')
                ->limit(5)
                ->get();
            
            // If no completed payments, get any recent payments
            if ($recentPayments->isEmpty()) {
                $recentPayments = Payment::with(['invoice.tenant'])
                    ->orderBy('payment_date', 'desc')
                    ->limit(5)
                    ->get();
            }

            // Unpaid invoices
            $unpaidInvoices = Invoice::with('tenant')
                ->where('status', '!=', 'paid')
                ->orderBy('due_date', 'asc')
                ->limit(5)
                ->get();

            $stats = [
                'total_rooms' => $totalRooms,
                'active_tenants' => $activeTenants,
                'unpaid_invoices' => $overdueInvoices,
                'monthly_revenue' => $monthlyRevenue,
            ];

            return view('dashboard', compact('stats', 'recentTenants', 'recentPayments', 'unpaidInvoices'));
        } catch (\Exception $e) {
            // Return view with empty data if there's an error
            $stats = [
                'total_rooms' => 0,
                'active_tenants' => 0,
                'unpaid_invoices' => 0,
                'monthly_revenue' => 0,
            ];
            return view('dashboard', [
                'stats' => $stats,
                'recentTenants' => collect(),
                'recentPayments' => collect(),
                'unpaidInvoices' => collect(),
            ]);
        }
    }

    /**
     * Get dashboard statistics
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function stats(Request $request): JsonResponse
    {
        try {
            // Basic counts
            $totalRooms = Room::count();
            $totalTenants = Tenant::count();
            $activeTenants = Tenant::where('active', true)->count();
            $availableRooms = Room::withCount(['tenants' => function ($query) {
                $query->where('active', true);
            }])->get()->filter(function ($room) {
                return $room->tenants_count < $room->capacity;
            })->count();

            // Financial statistics
            $totalInvoices = Invoice::count();
            $paidInvoices = Invoice::where('status', 'paid')->count();
            $pendingInvoices = Invoice::where('status', 'pending')->count();
            $overdueInvoices = Invoice::where('due_date', '<', now())
                ->where('status', '!=', 'paid')
                ->count();

            // Revenue statistics
            $totalRevenue = Payment::where('status', 'completed')->sum('amount');
            $monthlyRevenue = Payment::where('status', 'completed')
                ->whereMonth('payment_date', now()->month)
                ->whereYear('payment_date', now()->year)
                ->sum('amount');

            $totalAdvancedPayments = AdvancedPayment::where('status', 'completed')->sum('amount');

            // Occupancy rate
            $totalCapacity = Room::sum('capacity');
            $occupancyRate = $totalCapacity > 0 ? round(($activeTenants / $totalCapacity) * 100, 2) : 0;

            // Recent activities
            $recentPayments = Payment::with(['invoice.tenant'])
                ->where('status', 'completed')
                ->orderBy('payment_date', 'desc')
                ->limit(5)
                ->get()
                ->map(function ($payment) {
                    return [
                        'id' => $payment->id,
                        'amount' => $payment->amount,
                        'tenant_name' => $payment->invoice->tenant->full_name ?? 'N/A',
                        'payment_date' => $payment->payment_date->format('Y-m-d'),
                        'method' => $payment->method,
                    ];
                });

            $recentInvoices = Invoice::with(['tenant'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get()
                ->map(function ($invoice) {
                    return [
                        'id' => $invoice->id,
                        'tenant_name' => $invoice->tenant->full_name ?? 'N/A',
                        'amount' => $invoice->total_amount,
                        'status' => $invoice->status,
                        'due_date' => $invoice->due_date->format('Y-m-d'),
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => [
                    'overview' => [
                        'total_rooms' => $totalRooms,
                        'total_tenants' => $totalTenants,
                        'active_tenants' => $activeTenants,
                        'available_rooms' => $availableRooms,
                        'occupancy_rate' => $occupancyRate,
                    ],
                    'financials' => [
                        'total_invoices' => $totalInvoices,
                        'paid_invoices' => $paidInvoices,
                        'pending_invoices' => $pendingInvoices,
                        'overdue_invoices' => $overdueInvoices,
                        'total_revenue' => $totalRevenue,
                        'monthly_revenue' => $monthlyRevenue,
                        'total_advanced_payments' => $totalAdvancedPayments,
                    ],
                    'recent_activities' => [
                        'recent_payments' => $recentPayments,
                        'recent_invoices' => $recentInvoices,
                    ]
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch dashboard statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get revenue analytics
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function revenue(Request $request): JsonResponse
    {
        try {
            $fromDate = $request->get('from_date', now()->subMonths(12)->startOfMonth());
            $toDate = $request->get('to_date', now()->endOfMonth());

            // Monthly revenue breakdown
            $monthlyRevenue = Payment::where('status', 'completed')
                ->whereBetween('payment_date', [$fromDate, $toDate])
                ->selectRaw('YEAR(payment_date) as year, MONTH(payment_date) as month, SUM(amount) as total')
                ->groupBy('year', 'month')
                ->orderBy('year', 'asc')
                ->orderBy('month', 'asc')
                ->get()
                ->map(function ($item) {
                    return [
                        'year' => $item->year,
                        'month' => $item->month,
                        'month_name' => date('F', mktime(0, 0, 0, $item->month, 1)),
                        'total' => number_format($item->total, 2),
                    ];
                });

            // Payment methods breakdown
            $methodsBreakdown = Payment::where('status', 'completed')
                ->whereBetween('payment_date', [$fromDate, $toDate])
                ->selectRaw('method, COUNT(*) as count, SUM(amount) as total')
                ->groupBy('method')
                ->get()
                ->map(function ($item) {
                    return [
                        'method' => $item->method,
                        'count' => $item->count,
                        'total' => number_format($item->total, 2),
                        'percentage' => 0, // Will be calculated below
                    ];
                });

            // Calculate percentages
            $totalAmount = $methodsBreakdown->sum(function ($item) {
                return str_replace(',', '', $item['total']);
            });

            $methodsBreakdown = $methodsBreakdown->map(function ($item) use ($totalAmount) {
                $itemAmount = str_replace(',', '', $item['total']);
                $item['percentage'] = $totalAmount > 0 ? round(($itemAmount / $totalAmount) * 100, 2) : 0;
                return $item;
            });

            // Year-over-year comparison
            $currentYear = now()->year;
            $previousYear = $currentYear - 1;

            $currentYearRevenue = Payment::where('status', 'completed')
                ->whereYear('payment_date', $currentYear)
                ->sum('amount');

            $previousYearRevenue = Payment::where('status', 'completed')
                ->whereYear('payment_date', $previousYear)
                ->sum('amount');

            $yoyGrowth = $previousYearRevenue > 0 
                ? round((($currentYearRevenue - $previousYearRevenue) / $previousYearRevenue) * 100, 2)
                : 0;

            return response()->json([
                'success' => true,
                'data' => [
                    'period' => [
                        'from_date' => $fromDate,
                        'to_date' => $toDate,
                    ],
                    'monthly_revenue' => $monthlyRevenue,
                    'methods_breakdown' => $methodsBreakdown,
                    'year_over_year' => [
                        'current_year' => number_format($currentYearRevenue, 2),
                        'previous_year' => number_format($previousYearRevenue, 2),
                        'growth_percentage' => $yoyGrowth,
                    ]
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch revenue analytics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display analytics view for web
     *
     * @return \Illuminate\View\View
     */
    public function analytics()
    {
        try {
            // Calculate KPIs
            $totalBeds = Room::sum('capacity');
            $occupiedBeds = Tenant::where('active', true)->count();
            $occupancyRate = $totalBeds > 0 ? round(($occupiedBeds / $totalBeds) * 100, 0) : 0;

            $totalRevenue = Payment::where('status', 'completed')->sum('amount');
            $paymentCount = Payment::where('status', 'completed')->count();

            $activeBoarders = Tenant::where('active', true)->count();
            $totalBoarders = Tenant::count();

            $totalInvoices = Invoice::count();
            $paidInvoices = Invoice::where('status', 'paid')->count();
            $collectionRate = $totalInvoices > 0 ? round(($paidInvoices / $totalInvoices) * 100, 0) : 0;

            $kpis = [
                ['label' => 'Occupancy Rate', 'value' => $occupancyRate . '%', 'sub' => $occupiedBeds . ' / ' . $totalBeds . ' beds occupied'],
                ['label' => 'Total Revenue', 'value' => '₱' . number_format($totalRevenue, 0), 'sub' => 'From ' . $paymentCount . ' payments'],
                ['label' => 'Active Boarders', 'value' => $activeBoarders, 'sub' => 'Out of ' . $totalBoarders . ' total'],
                ['label' => 'Collection Rate', 'value' => $collectionRate . '%', 'sub' => $paidInvoices . ' / ' . $totalInvoices . ' paid'],
            ];

            // Financial summary
            $totalExpectedRevenue = Invoice::sum('total_amount_payable');
            $totalCollected = Payment::where('status', 'completed')->sum('amount');
            $pendingCollections = Invoice::where('status', '!=', 'paid')->sum('total_amount_payable');
            $avgRentPerBed = Room::count() > 0 ? round(Room::avg('monthly_rent'), 0) : 0;
            $monthlyRevenuePotential = $totalBeds * $avgRentPerBed;
            $currentMonthlyRevenue = Payment::where('status', 'completed')
                ->whereMonth('payment_date', now()->month)
                ->whereYear('payment_date', now()->year)
                ->sum('amount');

            $financial = [
                ['label' => 'Total Expected Revenue (All Invoices)', 'value' => '₱' . number_format($totalExpectedRevenue, 0)],
                ['label' => 'Total Collected (Payments Received)', 'value' => '₱' . number_format($totalCollected, 0)],
                ['label' => 'Pending Collections (Unpaid + Overdue)', 'value' => '₱' . number_format($pendingCollections, 0)],
                ['label' => 'Average Rent per Bed', 'value' => '₱' . number_format($avgRentPerBed, 0)],
                ['label' => 'Monthly Revenue Potential (100% Occupancy)', 'value' => '₱' . number_format($monthlyRevenuePotential, 0)],
                ['label' => 'Current Monthly Revenue', 'value' => '₱' . number_format($currentMonthlyRevenue, 0)],
            ];

            $overdueCount = Invoice::where('due_date', '<', now())
                ->where('status', '!=', 'paid')
                ->count();

            return view('analytics', compact('kpis', 'financial', 'overdueCount'));
        } catch (\Exception $e) {
            $kpis = [
                ['label' => 'Occupancy Rate', 'value' => '0%', 'sub' => '0 / 0 beds occupied'],
                ['label' => 'Total Revenue', 'value' => '₱0', 'sub' => 'From 0 payments'],
                ['label' => 'Active Boarders', 'value' => '0', 'sub' => 'Out of 0 total'],
                ['label' => 'Collection Rate', 'value' => '0%', 'sub' => '0 / 0 paid'],
            ];
            $financial = [];
            $overdueCount = 0;
            return view('analytics', compact('kpis', 'financial', 'overdueCount'));
        }
    }
}
