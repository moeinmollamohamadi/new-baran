<?php

namespace App\Http\Livewire\Admin;

use App\Models\Invoice;
use Livewire\Component;
use Livewire\WithPagination;

class ShowInvoices extends Component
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
        $invoices = Invoice::query()
            ->orderByDesc('id');

        return view('livewire.admin.show-invoices', [

            'invoices' => $invoices->get(),
        ]);
    }
}
