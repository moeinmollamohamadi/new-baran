<?php

namespace App\Http\Livewire\Admin;

use App\Models\Admin;
use App\Models\Agent;
use App\Models\Agricul;
use App\Models\CopmpanyApi;
use App\Models\Group;
use App\Models\Owner;
use App\Models\Permission;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class PermissionMembersList extends Component
{
    use WithPagination;

    public Permission $permission;
    public string $searchGroup = '';
    public string $searchUser = '';
    public string $description = '';
    protected $queryString = ['page'];

    public function mount(Permission $permission)
    {
        $this->permission = $permission;
        $this->description = $permission->description;
    }

    public function updated()
    {
        $this->validate();
    }

    public function storePermission()
    {
        $this->validate();

        $this->permission->update([
            'description' => $this->description,
        ]);

        $this->permission->refresh();
        $this->emitSelf('saved');
    }

    public function revokeGroup(Group $group)
    {
        $group->revokePermissions($this->permission);
    }

//    public function updatingSearch()
//    {
//        $this->resetPage();
//    }

    public function revokeUser(User $user)
    {
        $user->revokePermissions($this->permission);
    }

    public function toggleUser(User $user)
    {
        if (!$user->hasPermission($this->permission))
            $user->assignPermissions($this->permission);
        else
            $user->revokePermissions($this->permission);

        $this->permission->refresh();
        $user->refresh();
    }

    public function toggleGroup(Group $group)
    {
        if (!$group->hasPermission($this->permission))
            $group->assignPermissions($this->permission);
        else
            $group->revokePermissions($this->permission);

        $this->permission->refresh();
        $group->refresh();
    }

    public function render()
    {
        $admins = Admin::query()
            ->selectRaw("*, concat(Name, ' ', Lname) as name")
            ->where('name', 'like', "%{$this->searchUser}%")
            ->orWhere('Mobile', 'like', "%{$this->searchUser}%");

        $agents = Agent::query()
            ->where('Name_Lname', 'like', "%{$this->searchUser}%")
            ->orWhere('Mobile', 'like', "%{$this->searchUser}%");

        $agriculs = Agricul::query()
            ->selectRaw("*, concat(Name, ' ', Lname) as name")
            ->where('name', 'like', "%{$this->searchUser}%")
            ->orWhere('Mobile', 'like', "%{$this->searchUser}%");

        $apis = CopmpanyApi::query()
            ->where('name', 'like', "%{$this->searchUser}%")
            ->orWhere('contact_mobile', 'like', "%{$this->searchUser}%");

        $owners = Owner::query()
            ->selectRaw("*, concat(Name, ' ', Lname) as name")
            ->where('name', 'like', "%{$this->searchUser}%")
            ->orWhere('Mobile2', 'like', "%{$this->searchUser}%")
            ->orWhere('Mobile1', 'like', "%{$this->searchUser}%");

        $groups = Group::query()
            ->where('name', 'like', "%{$this->searchGroup}%")
            ->orWhere('description', 'like', "%{$this->searchGroup}%");

        return view('livewire.admin.permission-members-list', [

            'members' => $this->permission->users()->paginate(30),
            'groups' => $this->permission->groups()->paginate(30),

            'searchedAdmins' => $this->searchUser ? $admins->with('user')->limit(8)->get() : [],
            'searchedAgents' => $this->searchUser ? $agents->with('user')->limit(8)->get() : [],
            'searchedAgriculs' => $this->searchUser ? $agriculs->with('user')->limit(8)->get() : [],
            'searchedOwners' => $this->searchUser ? $owners->with('user')->limit(8)->get() : [],
            'searchedApis' => $this->searchUser ? $apis->with('user')->limit(8)->get() : [],

            'searchedGroups' => $this->searchGroup ? $groups->limit(5)->get() : []
        ])
            ->layout('layouts.tailwind-admin');

    }

    protected function getRules(): array
    {
        return [
            'description' => ['required', 'string']
        ];
    }
}
