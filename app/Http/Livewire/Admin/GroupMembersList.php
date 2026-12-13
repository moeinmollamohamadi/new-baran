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
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class GroupMembersList extends Component
{
    use WithPagination;

    public Group $group;
    public string $searchUser = '';
    public string $searchPermission = '';
    public string $name = '';
    protected $queryString = ['page'];

    public function mount(Group $group)
    {
        $this->group = $group;
        $this->name = $group->name;
    }

    public function updated()
    {
        $this->validate();
    }

    public function storeGroup()
    {
        $this->validate();

        $this->group->update([
            'name' => $this->name,
            'slug' => Str::slug($this->name, '-', 'fa'),
        ]);

        $this->group->refresh();
        $this->emitSelf('saved');
    }

    public function delete(User $user)
    {
        $user->revokeGroup($this->group);
    }

//    public function updatingSearch()
//    {
//        $this->resetPage();
//    }

    public function revoke(Permission $per)
    {
        $this->group->revokePermissions($per);
    }

    public function toggleUser(User $user)
    {
        if (!$user->hasGroup($this->group))
            $user->assignGroup($this->group);
        else
            $user->revokeGroup($this->group);

        $this->group->refresh();
        $user->refresh();
    }

    public function togglePermission(Permission $permission)
    {
        if (!$this->group->hasPermission($permission))
            $this->group->assignPermissions($permission);
        else
            $this->group->revokePermissions($permission);

        $permission->refresh();
        $this->group->refresh();
    }

    public function render()
    {

        if ($this->searchUser){
            $admins = Admin::query()
                ->where('Name', 'like', "%{$this->searchUser}%")
                ->orWhere('Lname', 'like', "%{$this->searchUser}%")
                ->orWhere('Mobile', 'like', "%{$this->searchUser}%");

            $agents = Agent::query()
                ->where('Name_Lname', 'like', "%{$this->searchUser}%")
                ->orWhere('Mobile', 'like', "%{$this->searchUser}%");

            $agriculs = Agricul::query()
                ->where('Name', 'like', "%{$this->searchUser}%")
                ->orWhere('Lname', 'like', "%{$this->searchUser}%")
                ->orWhere('Mobile', 'like', "%{$this->searchUser}%");

            $apis = CopmpanyApi::query()
                ->where('name', 'like', "%{$this->searchUser}%")
                ->orWhere('contact_mobile', 'like', "%{$this->searchUser}%");



            $owners = Owner::query()
            ->where('Name', 'like', "%{$this->searchUser}%")
            ->orWhere('Lname', 'like', "%{$this->searchUser}%")
            ->orWhere('Mobile2', 'like', "%{$this->searchUser}%")
            ->orWhere('Mobile1', 'like', "%{$this->searchUser}%");
        }else{
            $owners = Owner::query()->orderBy('id','desc');
            $apis = CopmpanyApi::query()->orderBy('id','desc');
            $agriculs = Agricul::query()->orderBy('id','desc');
            $agents = Agent::query()->orderBy('id','desc');
            $admins = Admin::query()->orderBy('id','desc');
        }

        if ($this->searchPermission){
            $permissions = Permission::query()
                ->where('name', 'like', "%{$this->searchPermission}%")
                ->orWhere('description', 'like', "%{$this->searchPermission}%");
        }else{
            $permissions = Permission::query()->orderBy('id','desc');
        }


        return view('livewire.admin.group-members-list', [

            'members' => $this->group->users()->paginate(30),
            'granted' => $this->group->permissions()->paginate(30),
            'permissions' =>  $permissions->paginate(30) ,

            'searchedAdmins' =>  $admins->with('user')->limit(10)->get() ,
            'searchedAgents' =>  $agents->with('user')->limit(10)->get() ,
            'searchedAgriculs' =>  $agriculs->with('user')->limit(10)->get(),
            'searchedOwners' =>  $owners->with('user')->limit(10)->get(),
            'searchedApis' =>  $apis->with('user')->limit(10)->get() ,

        ])
            ->layout('layouts.tailwind-admin');

    }

    protected function getRules(): array
    {
        return [
            'name' => ['required', 'string', Rule::unique('groups', 'name')->ignore(($this->group ?? new Group())->slug, 'slug')]
        ];
    }
}
