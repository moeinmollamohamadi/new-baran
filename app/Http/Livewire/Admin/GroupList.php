<?php

namespace App\Http\Livewire\Admin;

use App\Models\Group;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class GroupList extends Component
{
    use WithPagination;

    public string $search = '';
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function delete(Group $group)
    {

        $group->delete();
    }

    public function render()
    {
        return view('livewire.admin.group-list', [

            'groups' => $this->groupsQuery()->paginate(30),
        ])
            ->layout('layouts.tailwind-admin');

    }

    /**
     * @return Builder
     */
    public function groupsQuery(): Builder
    {
        $groups = Group::query();

        if ($this->search) {
            $groups
                ->where('name', 'like', "%$this->search%")
                ->orWhere('description', 'like', "%$this->search%");
        }
        return $groups;
    }
}
