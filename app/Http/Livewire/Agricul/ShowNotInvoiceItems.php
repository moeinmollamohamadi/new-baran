<?php

namespace App\Http\Livewire\Agricul;

use App\Models\InvoiceItem;
use App\Models\LocalHesabfaInvoiceItem;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class ShowNotInvoiceItems extends Component
{
    use WithPagination;

    public string $search = '';
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
    }

    public function render()
    {
        $items = InvoiceItem::query()
            ->whereNull('invoice_id')
            ->where('user_id', auth()->id());

        return view('livewire.agricul.show-not-invoice-items', [

            'items' => $items->get(),
        ]);
    }
}
