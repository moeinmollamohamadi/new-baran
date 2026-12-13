<?php

namespace App\Http\Livewire\Admin;

use App\Models\CopmpanyApi;
use Livewire\Component;
use Livewire\WithPagination;

class ShowAPIs extends Component
{
    use WithPagination;

    public $search = '';
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->search = '';
    }

    public function render()
    {
        $apis = CopmpanyApi::query()->select('id');

        if ($this->search) {
            $apis
                ->where('name', 'like', "%$this->search%");
        }

        return view('livewire.admin.show-apis')
            ->with('apis', $apis->get())
            ->layout('layouts.tailwind-admin');

    }
}
