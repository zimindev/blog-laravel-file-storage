<?php

Route::get('/invoices/{invoice}', function (Invoice $invoice) {
    Gate::authorize('view', $invoice);

    return Storage::download($invoice->path, "invoice-$invoice->id.pdf");
})->middleware('auth');
