<?php

namespace App\Http\Livewire\Admin;

use App\Models\InvoiceItem;
use App\Models\LocalHesabfaInvoiceItem;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Metif12\LaravelHesabfa\Models\HesabfaInvoice;

class ShowNotInvoices extends Component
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
        $user_ids = InvoiceItem::query()
            ->whereNull('invoice_id')
            ->selectRaw('distinct `user_id`')
            ->pluck('user_id');

        $users = User::query()->find($user_ids);

        return view('livewire.admin.show-not-invoices', [

            'users' => $users,
        ]);
    }
}
