<?php

namespace App\Listeners\Invoice;

use App\Events\Invoice\InvoiceCreated;
use App\Http\Integrations\Hesabfa\HesabfaConnector;
use App\Http\Integrations\Hesabfa\Requests\HesabfaSaveInvoiceRequest;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Kavoshgaran\Hesabfa\HesabfaApi;

class SaveInvoiceInHesabfa
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param InvoiceCreated $event
     * @return void
     */
    public function handle(InvoiceCreated $event)
    {
        $invoice = Invoice::query()->find($event->invoiceId);

        $data = [
            'InvoiceType' => $invoice->type,
            'ContactCode' => $invoice->user->hesabfa_code,
            'Date' => now()->toDateTimeString(),
            'DueDate' => now()->toDateTimeString(),
            'Status' => Invoice::STATUS_DRAFT,
            'InvoiceItems' => [],
        ];

        $items = InvoiceItem::query()
            ->where('invoice_id', $invoice->id)
            ->get();

        foreach ($items as $item) {
            $data['InvoiceItems'][] = [
                'ItemCode' => $item->hesabfa_code,
                'Description' => $item['title'],
                'Quantity' => $item['quantity'],
                'UnitPrice' => $item['unit_price'],
                'Discount' => $item['discount'],
                'Tax' => $item['tax'],
            ];
        }

        if (!$data['InvoiceItems']) return;

        $connector = new HesabfaConnector();
        $req = new HesabfaSaveInvoiceRequest($data);

        $result = $connector->send($req)->throw()->json();

        $invoice->update([
            'hesabfa_id' => $result['Id'],
            'hesabfa_number' => $result['Number'],
        ]);
    }
}
