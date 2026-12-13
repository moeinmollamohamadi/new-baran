<?php

namespace App\Http\Livewire\Admin\Components;

use App\Events\Admin\APIHoleRemoved;
use App\Models\CopmpanyApi;
use App\Models\CopmpanyHoles;
use Livewire\Component;
use Livewire\WithPagination;

class Api extends Component
{
    use WithPagination;

    public $search = '';
    protected $queryString = ['page', 'search'];
    public CopmpanyApi $companyApi;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount(CopmpanyApi $company)
    {
        $this->companyApi = $company;
    }

    public function regenerateKey()
    {
        $this->companyApi->update([

            'key' => CopmpanyApi::generateKey(),
        ]);
    }

    public function deleteApi()
    {
        foreach ( CopmpanyHoles::query()->where('company_id', $this->companyApi->id)->pluck('hole_id') as $hid ){
            event(new APIHoleRemoved($this->companyApi->id, $hid));
        }

        CopmpanyHoles::query()->where('company_id', $this->companyApi->id)->delete();

        $this->companyApi->delete();
    }

    public function toggleStatusApi()
    {
        $this->companyApi->toggleStatus();
    }

    public function render()
    {
        return view('livewire.admin.components.api');
    }
}
