<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\MaterialUsage;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaterialUsageController extends Controller
{
    /**
     * Display material usage records.
     */
    public function index(Request $request)
    {
        $query = MaterialUsage::with([
            'material',
            'order',
            'recorder'
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('material', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('material_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('order_id')) {
            $query->where('order_id', $request->order_id);
        }

        $usages = $query->latest()->paginate(10)->withQueryString();

        return view('material-usages.index', compact('usages'));
    }

    /**
     * Display material usage form.
     */
    public function create()
    {
        $materials = Material::where('quantity_on_hand', '>', 0)
            ->orderBy('name')
            ->get();

        $orders = Order::whereNotIn('status', ['completed', 'cancelled'])
            ->latest()
            ->get();

        return view('material-usages.create', compact(
            'materials',
            'orders'
        ));
    }

    /**
     * Record material consumption and update stock.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',

            'material_id' => 'required|exists:materials,id',

            'quantity_used' => 'required|numeric|gt:0',

            'usage_date' => 'required|date',

            'notes' => 'nullable|string',
        ]);

        $recorderId = auth()->id() ?? User::query()->value('id');

        if (!$recorderId) {
            return back()
                ->withInput()
                ->with('error', 'A user account must exist before recording material usage.');
        }

        DB::transaction(function () use ($validated, $recorderId) {

            // Lock the material row to prevent simultaneous stock deductions.
            $material = Material::whereKey($validated['material_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $quantityUsed = (float) $validated['quantity_used'];

            $availableStock = (float) $material->quantity_on_hand;

            // Prevent stock from becoming negative.
            if ($quantityUsed > $availableStock) {
                throw new \RuntimeException(
                    "Insufficient stock. Available quantity: {$availableStock} {$material->unit}."
                );
            }

            $unitCost = (float) $material->unit_cost;

            $totalCost = round($quantityUsed * $unitCost, 2);

            // Record material consumption.
            MaterialUsage::create([
                'order_id' => $validated['order_id'],
                'material_id' => $material->id,
                'recorded_by' => $recorderId,
                'quantity_used' => $quantityUsed,
                'unit_cost' => $unitCost,
                'total_cost' => $totalCost,
                'usage_date' => $validated['usage_date'],
                'notes' => $validated['notes'] ?? null,
            ]);

            // Deduct consumed quantity from inventory.
            $material->decrement('quantity_on_hand', $quantityUsed);
        });

        return redirect()
            ->route('material-usages.index')
            ->with('success', 'Material usage recorded and inventory updated successfully.');
    }

    /**
     * Display an individual usage record.
     */
    public function show(MaterialUsage $materialUsage)
    {
        $materialUsage->load([
            'material',
            'order',
            'recorder'
        ]);

        return view('material-usages.show', [
            'usage' => $materialUsage,
        ]);
    }
}