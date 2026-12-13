<?php

namespace App\Http\Livewire\Admin;

use App\Models\Invoice;
use Livewire\Component;
use Livewire\WithPagination;

class ShowInvoiceOperations extends Component
{
    use WithPagination;

    public $search = '';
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
}
