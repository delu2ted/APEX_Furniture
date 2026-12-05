<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ClientController extends Controller
{
    /**
     * Display all clients.
     */
    public function index(Request $request)
    {
        $query = Client::query();

        // Search clients
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('client_code', 'like', "%{$search}%")
                    ->orWhere('company_name', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by client type
        if ($request->filled('client_type')) {
            $query->where('client_type', $request->client_type);
        }

        $clients = $query->latest()->paginate(10)->withQueryString();

        return view('clients.index', compact('clients'));
    }

    /**
     * Display the client registration form.
     */
    public function create()
    {
        return view('clients.create');
    }

    /**
     * Save a new client.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_type' => 'required|in:individual,company',
            'company_name' => 'nullable|string|max:255',
            'contact_person' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:30',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        // Generate a unique client code
        do {
            $clientCode = 'CL-' . strtoupper(Str::random(6));
        } while (Client::where('client_code', $clientCode)->exists());

        $validated['client_code'] = $clientCode;

        Client::create($validated);

        return redirect()
            ->route('clients.index')
            ->with('success', 'Client registered successfully.');
    }

    /**
     * Display a client's details.
     */
    public function show(Client $client)
    {
        $client->load('orders', 'invoices');

        return view('clients.show', compact('client'));
    }

    /**
     * Display the client editing form.
     */
    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    /**
     * Update an existing client.
     */
    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'client_type' => 'required|in:individual,company',
            'company_name' => 'nullable|string|max:255',
            'contact_person' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:30',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $client->update($validated);

        return redirect()
            ->route('clients.index')
            ->with('success', 'Client information updated successfully.');
    }

    /**
     * Delete a client.
     */
    public function destroy(Client $client)
    {
        // Prevent deletion if the client has existing orders or invoices.
        if ($client->orders()->exists() || $client->invoices()->exists()) {
            return redirect()
                ->route('clients.index')
                ->with('error', 'This client cannot be deleted because they have existing transactions.');
        }

        $client->delete();

        return redirect()
            ->route('clients.index')
            ->with('success', 'Client deleted successfully.');
    }
}