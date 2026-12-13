<?php

namespace App\Http\Livewire\Admin;

use App\Models\AgriculRegistration;
use Livewire\Component;
use Livewire\WithPagination;

class RegisterAgricul extends Component
{
    use WithPagination;

    public string $search = '';
    protected $queryString = ['page'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function delete(AgriculRegistration $agriculture)
    {
        $agriculture->delete();
    }

    public function render()
    {
        $agricultures = AgriculRegistration::query()->orderBy('id', 'desc');

        if ($this->search) {
            $agricultures
                ->where('first_name', 'like', "%$this->search%")
                ->orWhere('last_name', 'like', "%$this->search%")
                ->orWhere('mobile', 'like', "%$this->search%");
        }


        return view('livewire.admin.register-agricul', [
            'agriculs' => $agricultures->paginate(30),
        ])->layout('layouts.tailwind-admin');
    }
}
