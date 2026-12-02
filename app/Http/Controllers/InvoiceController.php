<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function download(Invoice $invoice)
    {
        $invoice->load(['payment.assignment.request', 'payment.parent']);

        abort_if($invoice->payment->parent_id !== auth()->id(), 403);

        $pdf = Pdf::loadView('parent.invoices.pdf', compact('invoice'));

        return $pdf->download('invoice-' . $invoice->invoice_number . '.pdf');
    }
}
