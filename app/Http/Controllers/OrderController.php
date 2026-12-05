<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Client;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Display all orders.
     */
    public function index(Request $request)
    {
        $query = Order::with('client');

        // Search orders
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('client', function ($clientQuery) use ($search) {
                        $clientQuery->where('contact_person', 'like', "%{$search}%")
                            ->orWhere('company_name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by order status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        return view('orders.index', compact('orders'));
    }

    /**
     * Display the order creation form.
     */
    public function create()
    {
        $clients = Client::orderBy('contact_person')->get();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('orders.create', compact('clients', 'categories'));
    }

    /**
     * Store a new order.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',

            'order_date' => 'required|date',

            'required_delivery_date' => 'nullable|date|after_or_equal:order_date',

            'priority' => 'required|in:low,normal,high,urgent',

            'special_instructions' => 'nullable|string',

            'items' => 'required|array|min:1',

            'items.*.category_id' => 'nullable|exists:categories,id',

            'items.*.product_name' => 'required|string|max:255',

            'items.*.description' => 'nullable|string',

            'items.*.quantity' => 'required|integer|min:1',

            'items.*.unit_price' => 'required|numeric|min:0',

            'items.*.specifications' => 'nullable|array',
        ]);

        // The creator will come from authentication once RBAC is implemented.
        $creatorId = auth()->id() ?? User::query()->value('id');

        if (!$creatorId) {
            return back()
                ->withInput()
                ->with('error', 'A user account must exist before an order can be created.');
        }

        DB::transaction(function () use ($validated, $creatorId) {

            // Generate a unique order number.
            do {
                $orderNumber = 'APX-' . now()->format('Y') . '-' . strtoupper(Str::random(6));
            } while (Order::where('order_number', $orderNumber)->exists());

            // Calculate the order total from its individual items.
            $totalAmount = collect($validated['items'])->sum(function ($item) {
                return $item['quantity'] * $item['unit_price'];
            });

            // Create the main order.
            $order = Order::create([
                'order_number' => $orderNumber,
                'client_id' => $validated['client_id'],
                'created_by' => $creatorId,
                'order_date' => $validated['order_date'],
                'required_delivery_date' => $validated['required_delivery_date'] ?? null,
                'status' => 'pending',
                'priority' => $validated['priority'],
                'total_amount' => $totalAmount,
                'special_instructions' => $validated['special_instructions'] ?? null,
            ]);

            // Save the furniture items.
            foreach ($validated['items'] as $item) {

                $lineTotal = $item['quantity'] * $item['unit_price'];

                $order->items()->create([
                    'category_id' => $item['category_id'] ?? null,
                    'product_name' => $item['product_name'],
                    'description' => $item['description'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $lineTotal,
                    'specifications' => $item['specifications'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('orders.index')
            ->with('success', 'Order created successfully.');
    }

    /**
     * Display an individual order.
     */
    public function show(Order $order)
    {
        $order->load([
            'client',
            'creator',
            'items.category',
            'designs',
            'productionTasks',
            'invoices.payments'
        ]);

        return view('orders.show', compact('order'));
    }

    /**
     * Display the order editing form.
     */
    public function edit(Order $order)
    {
        if (in_array($order->status, ['completed', 'cancelled'])) {
            return redirect()
                ->route('orders.show', $order)
                ->with('error', 'Completed or cancelled orders cannot be edited.');
        }

        $order->load('items');

        $clients = Client::orderBy('contact_person')->get();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('orders.edit', compact('order', 'clients', 'categories'));
    }

    /**
     * Update an existing order.
     */
    public function update(Request $request, Order $order)
    {
        if (in_array($order->status, ['completed', 'cancelled'])) {
            return back()->with('error', 'This order can no longer be modified.');
        }

        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',

            'order_date' => 'required|date',

            'required_delivery_date' => 'nullable|date|after_or_equal:order_date',

            'priority' => 'required|in:low,normal,high,urgent',

            'status' => 'required|in:pending,approved,in_production,completed,cancelled',

            'special_instructions' => 'nullable|string',

            'items' => 'required|array|min:1',

            'items.*.category_id' => 'nullable|exists:categories,id',

            'items.*.product_name' => 'required|string|max:255',

            'items.*.description' => 'nullable|string',

            'items.*.quantity' => 'required|integer|min:1',

            'items.*.unit_price' => 'required|numeric|min:0',

            'items.*.specifications' => 'nullable|array',
        ]);

        DB::transaction(function () use ($validated, $order) {

            $totalAmount = collect($validated['items'])->sum(function ($item) {
                return $item['quantity'] * $item['unit_price'];
            });

            $order->update([
                'client_id' => $validated['client_id'],
                'order_date' => $validated['order_date'],
                'required_delivery_date' => $validated['required_delivery_date'] ?? null,
                'priority' => $validated['priority'],
                'status' => $validated['status'],
                'total_amount' => $totalAmount,
                'special_instructions' => $validated['special_instructions'] ?? null,
            ]);

            // Replace the existing order items with the submitted items.
            $order->items()->delete();

            foreach ($validated['items'] as $item) {

                $lineTotal = $item['quantity'] * $item['unit_price'];

                $order->items()->create([
                    'category_id' => $item['category_id'] ?? null,
                    'product_name' => $item['product_name'],
                    'description' => $item['description'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $lineTotal,
                    'specifications' => $item['specifications'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Order updated successfully.');
    }

    /**
     * Delete an order.
     */
    public function destroy(Order $order)
    {
        if (
            $order->invoices()->exists() ||
            $order->materialUsages()->exists()
        ) {
            return redirect()
                ->route('orders.index')
                ->with('error', 'This order cannot be deleted because it has associated financial or inventory records.');
        }

        DB::transaction(function () use ($order) {

            $order->items()->delete();

            $order->designs()->delete();

            $order->productionTasks()->delete();

            $order->delete();
        });

        return redirect()
            ->route('orders.index')
            ->with('success', 'Order deleted successfully.');
    }
}