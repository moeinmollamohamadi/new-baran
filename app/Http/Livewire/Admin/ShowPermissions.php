<?php

namespace App\Http\Livewire\Admin;

use App\Models\Permission;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class ShowPermissions extends Component
{
    use WithPagination;

    public string $search = '';
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function delete(Permission $permission)
    {
        $permission->delete();
    }

    public function render()
    {
        return view('livewire.admin.show-permissions', [

            'permissions' => $this->permissionsQuery()->paginate(12),
        ])
            ->layout('layouts.tailwind-admin');

    }

    /**
     * @return Builder
     */
    public function permissionsQuery(): Builder
    {
        $permissions = Permission::query();

        if ($this->search) {
            $permissions
                ->where('name', 'like', "%$this->search%")
                ->orWhere('description', 'like', "%$this->search%");
        }
        return $permissions;
    }
}
