<?php

namespace App\Http\Livewire\Agricul;

use App\Models\Invoice;
use Livewire\Component;
use Livewire\WithPagination;

class ShowInvoice extends Component
{
    use WithPagination;

    public $search = '';
    public $invoice;
    protected $queryString = ['page', 'search'];

    public function mount(Invoice $invoice)
    {
        $this->invoice = $invoice;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }
}
