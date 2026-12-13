<?php

namespace App\Http\Livewire\Admin;

use App\Models\Pest;
use Livewire\Component;
use Livewire\WithPagination;

class ShowPests extends Component
{
    use WithPagination;

    public string $search = '';
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function delete(Pest $pest)
    {
        $pest->delete();
        $this->redirectRoute('nAdmin.pests');
    }

    public function render()
    {
        $pests = Pest::query();

        if ($this->search) {
            $pests
                ->where('name', 'like', "%$this->search%");
        }

        return view('livewire.admin.show-pests', [

            'pests' => $pests->paginate(30),
        ])
            ->layout('layouts.tailwind-admin');

    }
}
