<?php

namespace App\Http\Livewire\Admin;

use App\Models\Admin;
use Livewire\Component;
use Livewire\WithPagination;

class ShowAdmins extends Component
{

    use WithPagination;

    public string $search = '';
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function toggleActivation(Admin $admin)
    {
        $admin->toggleActivation();
        $this->redirectRoute('nAdmin.admins');
    }

    public function delete(Admin $admin)
    {
        $admin->delete();
        $this->redirectRoute('nAdmin.admins');
    }

    public function render()
    {
        $admins = Admin::query()->orderBy('id','desc');

        if ($this->search) {
            $admins
                ->where('Name', 'like', "%$this->search%")
                ->orWhere('Lname', 'like', "%$this->search%")
                ->orWhere('Mobile', 'like', "%$this->search%");
        }

        return view('livewire.admin.show-admins', [

            'admins' => $admins->paginate(30),
        ])
            ->layout('layouts.tailwind-admin');

    }
}
