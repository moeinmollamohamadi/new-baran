<?php

namespace App\Http\Livewire\Admin;

use App\Models\LocalHesabfaInvoiceItem;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Metif12\LaravelHesabfa\Models\HesabfaInvoice;

class ShowNotInvoiceOperations extends Component
{
    use WithPagination;

    public $search = '';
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
}
