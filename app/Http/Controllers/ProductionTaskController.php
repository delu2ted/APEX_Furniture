<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ProductionTask;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductionTaskController extends Controller
{
    /**
     * Display production tasks.
     */
    public function index(Request $request)
    {
        $query = ProductionTask::with(['order.client', 'assignee']);

        // Search tasks.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('task_name', 'like', "%{$search}%")
                    ->orWhereHas('order', function ($orderQuery) use ($search) {
                        $orderQuery->where('order_number', 'like', "%{$search}%");
                    })
                    ->orWhereHas('assignee', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by task status.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by assigned employee.
        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        $tasks = $query->latest()->paginate(10)->withQueryString();

        $employees = User::whereIn('role', ['craftsman', 'designer'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('production-tasks.index', compact('tasks', 'employees'));
    }

    /**
     * Display task creation form.
     */
    public function create()
    {
        $orders = Order::with('client')
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->latest()
            ->get();

        $employees = User::whereIn('role', ['craftsman', 'designer'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('production-tasks.create', compact('orders', 'employees'));
    }

    /**
     * Create a production task.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',

            'assigned_to' => [
                'nullable',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->whereIn('role', ['craftsman', 'designer'])
                        ->where('is_active', true);
                }),
            ],

            'task_name' => 'required|string|max:255',

            'description' => 'nullable|string',

            'scheduled_start' => 'required|date',

            'scheduled_end' => 'required|date|after:scheduled_start',

            'estimated_hours' => 'nullable|numeric|min:0.1|max:1000',

            'notes' => 'nullable|string',
        ]);

        $validated['status'] = 'pending';

        ProductionTask::create($validated);

        return redirect()
            ->route('production-tasks.index')
            ->with('success', 'Production task created successfully.');
    }

    /**
     * Display task details.
     */
    public function show(ProductionTask $productionTask)
    {
        $productionTask->load(['order.client', 'assignee']);

        return view('production-tasks.show', [
            'task' => $productionTask,
        ]);
    }

    /**
     * Display task editing form.
     */
    public function edit(ProductionTask $productionTask)
    {
        $orders = Order::with('client')->latest()->get();

        $employees = User::whereIn('role', ['craftsman', 'designer'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('production-tasks.edit', [
            'task' => $productionTask,
            'orders' => $orders,
            'employees' => $employees,
        ]);
    }

    /**
     * Update a production task.
     */
    public function update(Request $request, ProductionTask $productionTask)
    {
        $validated = $request->validate([
            'assigned_to' => [
                'nullable',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->whereIn('role', ['craftsman', 'designer'])
                        ->where('is_active', true);
                }),
            ],

            'task_name' => 'required|string|max:255',

            'description' => 'nullable|string',

            'status' => 'required|in:pending,in_progress,completed,on_hold,cancelled',

            'scheduled_start' => 'required|date',

            'scheduled_end' => 'required|date|after:scheduled_start',

            'estimated_hours' => 'nullable|numeric|min:0.1|max:1000',

            'notes' => 'nullable|string',
        ]);

        // Record when work actually starts.
        if (
            $validated['status'] === 'in_progress' &&
            !$productionTask->actual_start
        ) {
            $validated['actual_start'] = now();
        }

        // Record when work is completed.
        if (
            $validated['status'] === 'completed' &&
            !$productionTask->actual_end
        ) {
            if (!$productionTask->actual_start) {
                return back()
                    ->withInput()
                    ->with('error', 'Start the task before marking it as completed.');
            }

            $validated['actual_end'] = now();
        }

        $productionTask->update($validated);

        return redirect()
            ->route('production-tasks.show', $productionTask)
            ->with('success', 'Production task updated successfully.');
    }

    /**
     * Delete a production task.
     */
    public function destroy(ProductionTask $productionTask)
    {
        if ($productionTask->status === 'completed') {
            return redirect()
                ->route('production-tasks.index')
                ->with('error', 'Completed production tasks cannot be deleted.');
        }

        $productionTask->delete();

        return redirect()
            ->route('production-tasks.index')
            ->with('success', 'Production task deleted successfully.');
    }
}