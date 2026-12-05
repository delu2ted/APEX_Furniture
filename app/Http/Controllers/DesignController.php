<?php

namespace App\Http\Controllers;

use App\Models\Design;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DesignController extends Controller
{
    /**
     * Display all designs.
     */
    public function index(Request $request)
    {
        $query = Design::with(['order.client', 'uploader']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('design_name', 'like', "%{$search}%")
                    ->orWhereHas('order', function ($orderQuery) use ($search) {
                        $orderQuery->where('order_number', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $designs = $query->latest()->paginate(10)->withQueryString();

        return view('designs.index', compact('designs'));
    }

    /**
     * Display the design upload form.
     */
    public function create()
    {
        $orders = Order::with('client')
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->latest()
            ->get();

        return view('designs.create', compact('orders'));
    }

    /**
     * Upload a new design.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'design_name' => 'required|string|max:255',
            'design_file' => 'required|file|mimes:pdf,jpg,jpeg,png,dwg,dxf|max:10240',
            'revision_notes' => 'nullable|string',
        ]);

        // Temporary fallback until authentication is implemented.
        $uploaderId = auth()->id() ?? User::query()->value('id');

        if (!$uploaderId) {
            return back()
                ->withInput()
                ->with('error', 'A user account must exist before uploading a design.');
        }

        $filePath = $request->file('design_file')
            ->store('designs', 'public');

        $latestVersion = Design::where('order_id', $validated['order_id'])
            ->max('version');

        Design::create([
            'order_id' => $validated['order_id'],
            'uploaded_by' => $uploaderId,
            'design_name' => $validated['design_name'],
            'file_path' => $filePath,
            'version' => ($latestVersion ?? 0) + 1,
            'status' => 'pending',
            'revision_notes' => $validated['revision_notes'] ?? null,
        ]);

        return redirect()
            ->route('designs.index')
            ->with('success', 'Design uploaded successfully.');
    }

    /**
     * Display a design.
     */
    public function show(Design $design)
    {
        $design->load(['order.client', 'uploader']);

        return view('designs.show', compact('design'));
    }

    /**
     * Display the design editing form.
     */
    public function edit(Design $design)
    {
        $orders = Order::with('client')->latest()->get();

        return view('designs.edit', compact('design', 'orders'));
    }

    /**
     * Update a design.
     */
    public function update(Request $request, Design $design)
    {
        $validated = $request->validate([
            'design_name' => 'required|string|max:255',
            'design_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,dwg,dxf|max:10240',
            'status' => 'required|in:pending,approved,revision_requested,rejected',
            'revision_notes' => 'nullable|string',
        ]);

        $design->update([
            'design_name' => $validated['design_name'],
            'status' => $validated['status'],
            'revision_notes' => $validated['revision_notes'] ?? null,
            'approved_at' => $validated['status'] === 'approved'
                ? ($design->approved_at ?? now())
                : null,
        ]);

        if ($request->hasFile('design_file')) {
            $newFilePath = $request->file('design_file')
                ->store('designs', 'public');

            $oldFilePath = $design->file_path;

            $design->update([
                'file_path' => $newFilePath,
            ]);

            if ($oldFilePath) {
                Storage::disk('public')->delete($oldFilePath);
            }
        }

        return redirect()
            ->route('designs.show', $design)
            ->with('success', 'Design updated successfully.');
    }

    /**
     * Delete a design.
     */
    public function destroy(Design $design)
    {
        if ($design->file_path) {
            Storage::disk('public')->delete($design->file_path);
        }

        $design->delete();

        return redirect()
            ->route('designs.index')
            ->with('success', 'Design deleted successfully.');
    }
}