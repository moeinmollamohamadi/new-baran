<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Invoice;
use Livewire\Component;

class EditInvoice extends Component
{
    public $invoice;
    public $date = '';
    public $dueDate = '';

    protected $listeners = ['setDate', 'setDueDate'];

    public function mount(Invoice $invoice)
    {
        $this->invoice = $invoice;

        $this->date = today()->toDateString();
        $this->dueDate = today()->toDateString();
    }

    public function setDate($unix)
    {
        $this->date = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function setDueDate($unix)
    {
        $this->dueDate = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function submit()
    {

    }
}
