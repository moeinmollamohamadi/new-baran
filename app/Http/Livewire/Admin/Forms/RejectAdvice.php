<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Advice;
use Livewire\Component;

class RejectAdvice extends Component
{
    public $advice = '';
    public string $reason_refused = '';

    public function mount(Advice $advice)
    {

        $this->advice = $advice;
    }

    public function getRules()
    {
        return [
            'reason_refused' => 'required|string|min:4|max:255',
        ];
    }

    public function store()
    {
        $this->validate();

        $this->advice->update([
            'is_refused' => 1,
            'reason_refused' => $this->reason_refused,
        ]);
        $this->redirectRoute('nAdmin.advices');


    }

    public function render()
    {
        return view('livewire.admin.forms.reject-advice')->layout('layouts.tailwind-admin');
    }
}
