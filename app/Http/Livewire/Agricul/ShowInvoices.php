<?php

namespace App\Http\Livewire\Agricul;

use App\Models\Invoice;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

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
            ->where('user_id', auth()->id());


        return view('livewire.agricul.show-invoices', [

            'invoices' => $invoices->get(),
        ]);
    }
}
