<?php

namespace App\Http\Livewire\Owner;

use App\Models\DeviceAlert;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;
use Livewire\WithPagination;

class ShowAlertDevice extends Component
{
    use WithPagination;

    public string $search = '';
    public $hid = '';
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $alerts = DeviceAlert::query()->orderBy('Date', 'desc')
            ->where('hid', SessionManager::getHoleId())
            ->where("Alart_Type", "<>", "MIN_SIM_CHARGE")
            ->where("Alart_Type", "<>", "MIN_DOWN_ZERO_TEMP")
            ->where("Alart_Type", "<>", "");

        return view('livewire.owner.show-alert-device', [
            'alerts' => $alerts->paginate(12),
        ]);
    }
}
