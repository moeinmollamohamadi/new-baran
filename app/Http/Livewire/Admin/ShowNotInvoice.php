<?php

namespace App\Http\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class ShowNotInvoice extends Component
{
    use WithPagination;

    public $search = '';
    public $user;
    protected $queryString = ['page', 'search'];

    public function mount(User $user)
    {
        $this->user = $user;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }
}
