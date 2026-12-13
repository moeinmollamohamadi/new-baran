<?php

namespace App\Http\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class ShowUsers extends Component
{
    use WithPagination;

    public string $search = '';
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function toggleActivation(User $admin)
    {
        $admin->toggleActivation();
        $this->redirectRoute('nAdmin.users');
    }

    public function delete(User $admin)
    {
        $admin->delete();
        $this->redirectRoute('nAdmin.users');
    }

    public function resetPassSetCount(User $admin)
    {
        $admin->update(['pass_sent_count' => 0]);
        $this->redirectRoute('nAdmin.users');
    }

    public function render()
    {
        $users = User::query() ->orderBy('id','desc');

        if ($this->search) {
            $users
                ->where('first_name', 'like', "%$this->search%")
                ->orWhere('last_name', 'like', "%$this->search%")
                ->orWhere('mobile', 'like', "%$this->search%");
        }

        return view('livewire.admin.show-users', [

            'users' => $users->paginate(30),
        ])
            ->layout('layouts.tailwind-admin');
    }
}
