<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Order;
use App\Models\Invoice;
use App\Models\Material;
use App\Models\ProductionTask;

class DashboardController extends Controller
{
    public function index()
    {
        // Client Statistics
        $totalClients = Client::count();

        // Order Statistics
        $totalOrders = Order::count();

        $pendingOrders = Order::where('status', 'pending')->count();

        $inProductionOrders = Order::where('status', 'in_production')->count();

        $completedOrders = Order::where('status', 'completed')->count();

        // Production Statistics
        $pendingTasks = ProductionTask::where('status', 'pending')->count();

        $inProgressTasks = ProductionTask::where('status', 'in_progress')->count();

        $completedTasks = ProductionTask::where('status', 'completed')->count();

        $overdueTasks = ProductionTask::whereNotNull('scheduled_end')
            ->where('scheduled_end', '<', now())
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->count();

        // Financial Statistics
        $outstandingPayments = Invoice::whereIn(
            'status',
            ['unpaid', 'partially_paid']
        )
            ->get()
            ->sum(fn ($invoice) => $invoice->balance);

        // Inventory Statistics
        $totalMaterials = Material::count();

        $lowStockMaterials = Material::whereColumn(
            'quantity_on_hand',
            '<=',
            'reorder_level'
        )->count();

        $totalInventoryValue = Material::selectRaw(
            'COALESCE(SUM(quantity_on_hand * unit_cost), 0) as inventory_value'
        )->value('inventory_value');

        // Recent Orders
        $recentOrders = Order::with('client')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalClients',
            'totalOrders',
            'pendingOrders',
            'inProductionOrders',
            'completedOrders',
            'pendingTasks',
            'inProgressTasks',
            'completedTasks',
            'overdueTasks',
            'outstandingPayments',
            'totalMaterials',
            'lowStockMaterials',
            'totalInventoryValue',
            'recentOrders'
        ));
    }
}