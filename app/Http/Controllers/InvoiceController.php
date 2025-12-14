<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function create()
    {
        $clients = Client::all();
        return Inertia::render('Invoices/Create', compact('clients'));
    }
    public function store(Request $request)
    {

        $validated = $request->validate([
            'emission_date' => 'required|date',
            'due_date' => 'required|date',
            'client_id' => 'required|exists:clients,id',
            'subtotal' => 'required',
            'tax_amount' => 'required',
            'total' => 'required',
        ]);
        $invoice = Invoice::create($validated);
        $invoice->invoice_details()->createMany($request->details);
    }
    public function show(Invoice $invoice)
    {
        $invoice->load('invoice_details');
        return Inertia::render('Invoices/Show', compact('invoice'));
    }
    public function print(string $id)
    {
        $invoices = Invoice::find($id);
        $invoices->load(['invoice_details', 'client']);
        $pdf = Pdf::loadView('pdf.invoice', compact('invoices'));
        return $pdf->stream('invoice.pdf');
    }
}
