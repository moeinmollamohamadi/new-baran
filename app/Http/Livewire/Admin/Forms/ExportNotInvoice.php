<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class ExportNotInvoice extends Component
{
    public $date = '';
    public $dueDate = '';
    public $user;
    protected $listeners = ['setDate', 'setDueDate'];

    public function mount(User $user)
    {
        $this->user = $user;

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

    public function export()
    {
        try {
            $this->user->withdraw();
            $this->redirectRoute('nAdmin.finance');
        } catch (Exception $exception) {
            Log::error($exception->getMessage());
        }
    }
}
