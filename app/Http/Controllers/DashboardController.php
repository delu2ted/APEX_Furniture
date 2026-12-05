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
        $totalClients = Client::count();

        $totalOrders = Order::count();

        $pendingOrders = Order::where('status', 'pending')->count();

        $productionOrders = Order::where('status', 'in_production')->count();

        $completedOrders = Order::where('status', 'completed')->count();

        $totalMaterials = Material::count();

        $pendingTasks = ProductionTask::where('status', 'pending')->count();

        $outstandingPayments = Invoice::whereIn('status', ['unpaid', 'partially_paid'])
            ->get()
            ->sum(fn ($invoice) => $invoice->balance);

        $recentOrders = Order::with('client')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalClients',
            'totalOrders',
            'pendingOrders',
            'productionOrders',
            'completedOrders',
            'totalMaterials',
            'pendingTasks',
            'outstandingPayments',
            'recentOrders',
            'lowStockMaterials',
            'totalInventoryValue'
        ));

        $inProgressTasks = ProductionTask::where('status', 'in_progress')->count();

        $completedTasks = ProductionTask::where('status', 'completed')->count();

        $overdueTasks = ProductionTask::whereDate('scheduled_end', '<', today())
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->count();

        $lowStockMaterials = Material::whereColumn(
            'quantity_on_hand',
            '<=',
            'reorder_level'
        )->count();

        $totalInventoryValue = Material::selectRaw(
            'SUM(quantity_on_hand * unit_cost) as inventory_value'
        )->value('inventory_value') ?? 0;
    }
}