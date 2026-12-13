<?php

namespace App\Http\Livewire\Agricul;

use Livewire\Component;
use Livewire\WithPagination;

class ShowFinance extends Component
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
}
