<?php

namespace App\Http\Livewire\Admin;

use App\Models\InvoiceItem;
use App\Models\LocalHesabfaInvoiceItem;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Metif12\LaravelHesabfa\Models\HesabfaInvoice;

class ShowNotInvoiceItems extends Component
{
    use WithPagination;

    public string $search = '';
    public $user;
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount(User $user)
    {
        $this->user = $user;
    }

    public function render()
    {
        $items = InvoiceItem::query()
            ->whereNull('invoice_id')
            ->where('user_id', $this->user->id);


        return view('livewire.admin.show-not-invoice-items', [

            'items' => $items->get(),
        ]);
    }
}
