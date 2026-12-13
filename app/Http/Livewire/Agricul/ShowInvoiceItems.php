<?php

namespace App\Http\Livewire\Agricul;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use Livewire\Component;
use Livewire\WithPagination;

class ShowInvoiceItems extends Component
{
    use WithPagination;

    public string $search = '';
    public $invoice;
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount(Invoice $invoice)
    {
        $this->invoice = $invoice;
    }

    public function render()
    {
        $items = InvoiceItem::query()
            ->where('invoice_id', $this->invoice->id);


        return view('livewire.agricul.show-invoice-items', [

            'items' => $items->get(),
        ]);
    }
}
