<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientPortalController extends Controller
{
    private function getClient()
    {
        return Client::where('user_id', auth()->id())->firstOrFail();
    }

    public function orders()
    {
        $client = $this->getClient();

        $orders = $client->orders()
            ->with(['items.category', 'invoices'])
            ->latest()
            ->paginate(10);

        return view('client-portal.orders', compact('client', 'orders'));
    }

    public function showOrder($id)
    {
        $client = $this->getClient();

        $order = $client->orders()
            ->with(['items.category', 'designs', 'productionTasks'])
            ->findOrFail($id);

        return view('client-portal.order-details', compact('order'));
    }

    public function invoices()
    {
        $client = $this->getClient();

        $invoices = $client->invoices()
            ->with(['order', 'payments'])
            ->latest()
            ->paginate(10);

        return view('client-portal.invoices', compact('invoices'));
    }

    public function showInvoice($id)
    {
        $client = $this->getClient();

        $invoice = $client->invoices()
            ->with(['order', 'payments'])
            ->findOrFail($id);

        return view('client-portal.invoice-details', compact('invoice'));
    }
}