<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Material;
use App\Models\Order;
use App\Models\Payment;
use App\Models\ProductionTask;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    /**
     * Display the management reports dashboard.
     */
    public function index(Request $request)
    {
        // Validate the selected reporting period.
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        // Default reporting period: beginning of the current month to today.
        $startDate = isset($validated['start_date'])
            ? Carbon::parse($validated['start_date'])->startOfDay()
            : now()->startOfMonth()->startOfDay();

        $endDate = isset($validated['end_date'])
            ? Carbon::parse($validated['end_date'])->endOfDay()
            : now()->endOfDay();

        /*
        |--------------------------------------------------------------------------
        | 1. SALES REPORT
        |--------------------------------------------------------------------------
        */

        $orders = Order::whereBetween('order_date', [
            $startDate,
            $endDate,
        ]);

        $totalOrders = (clone $orders)->count();

        $totalSales = (clone $orders)->sum('total_amount');

        $averageOrderValue = $totalOrders > 0
            ? $totalSales / $totalOrders
            : 0;

        $ordersByStatus = (clone $orders)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $ordersByMonth = (clone $orders)
            ->selectRaw("DATE_FORMAT(order_date, '%Y-%m') as month, SUM(total_amount) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 2. FINANCIAL REPORT
        |--------------------------------------------------------------------------
        */

        $invoices = Invoice::whereBetween('issue_date', [
            $startDate,
            $endDate,
        ]);

        $totalInvoices = (clone $invoices)->count();

        $totalInvoiced = (clone $invoices)->sum('total_amount');

        $invoiceRecords = (clone $invoices)
            ->withSum('payments', 'amount')
            ->get();

        $outstandingBalance = $invoiceRecords->sum(function ($invoice) {
            $amountPaid = (float) ($invoice->payments_sum_amount ?? 0);

            return max(
                0,
                (float) $invoice->total_amount - $amountPaid
            );
        });

        $payments = Payment::whereBetween('payment_date', [
            $startDate,
            $endDate,
        ]);

        $totalPaymentsReceived = (clone $payments)->sum('amount');

        $numberOfPayments = (clone $payments)->count();

        $paymentsByMethod = (clone $payments)
            ->selectRaw('payment_method, COUNT(*) as total, SUM(amount) as amount')
            ->groupBy('payment_method')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 3. PRODUCTION REPORT
        |--------------------------------------------------------------------------
        */

        $productionTasks = ProductionTask::whereBetween('created_at', [
            $startDate,
            $endDate,
        ]);

        $totalProductionTasks = (clone $productionTasks)->count();

        $tasksByStatus = (clone $productionTasks)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $completedTasks = (clone $productionTasks)
            ->where('status', 'completed')
            ->count();

        $pendingTasks = (clone $productionTasks)
            ->where('status', 'pending')
            ->count();

        $inProgressTasks = (clone $productionTasks)
            ->where('status', 'in_progress')
            ->count();

        $overdueTasks = ProductionTask::whereNotNull('scheduled_end')
            ->where('scheduled_end', '<', now())
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->count();

        /*
        |--------------------------------------------------------------------------
        | 4. INVENTORY REPORT
        |--------------------------------------------------------------------------
        */

        $totalMaterials = Material::count();

        $lowStockMaterials = Material::whereColumn(
            'quantity_on_hand',
            '<=',
            'reorder_level'
        )->count();

        $totalInventoryValue = Material::selectRaw(
            'COALESCE(SUM(quantity_on_hand * unit_cost), 0) as inventory_value'
        )->value('inventory_value');

        $lowStockItems = Material::whereColumn(
            'quantity_on_hand',
            '<=',
            'reorder_level'
        )->orderBy('quantity_on_hand')->limit(10)->get();

        /*
        |--------------------------------------------------------------------------
        | 5. RETURN REPORT DATA
        |--------------------------------------------------------------------------
        */

        return view('reports.index', compact(
            'startDate',
            'endDate',

            // Sales
            'totalOrders',
            'totalSales',
            'averageOrderValue',
            'ordersByStatus',
            'ordersByMonth',

            // Financial
            'totalInvoices',
            'totalInvoiced',
            'outstandingBalance',
            'totalPaymentsReceived',
            'numberOfPayments',
            'paymentsByMethod',

            // Production
            'totalProductionTasks',
            'tasksByStatus',
            'completedTasks',
            'pendingTasks',
            'inProgressTasks',
            'overdueTasks',

            // Inventory
            'totalMaterials',
            'lowStockMaterials',
            'totalInventoryValue',
            'lowStockItems'
        ));
    }
}