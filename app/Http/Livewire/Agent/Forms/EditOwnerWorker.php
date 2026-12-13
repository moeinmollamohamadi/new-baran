<?php

namespace App\Http\Livewire\Agent\Forms;

use App\Models\Owner;
use Livewire\Component;

class EditOwnerWorker extends Component
{
    public $owner;

    public $worker_name = '';
    public $worker_mobile = '';

    public function mount(Owner $owner)
    {
        $this->owner = $owner;

        $this->worker_mobile = $owner->Mobile2 ?? '';
        $this->worker_name = $owner->WorkerFLname ?? '';
    }

    public function updated()
    {
        $this->validate();
    }

    public function storeOwner()
    {
        $this->validate();

        $this->owner->update([

            'WorkerFLname' => $this->worker_name,
            'Mobile2' => $this->worker_mobile,
        ]);

        $this->emitSelf('saved');
    }

    protected function getRules()
    {
        return [

            'worker_name' => 'required|min:3',
            'worker_mobile' => ['required', 'mobile'],
        ];
    }
}
