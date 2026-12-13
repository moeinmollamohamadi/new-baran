<?php

namespace App\Http\Livewire\Agent;

use App\Models\Hole;
use App\Models\SellWater;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class ShowWaterTransactions extends Component
{
    use WithPagination;

    public string $search = '';
    public $hid;
    protected $queryString = ['page', 'hid', 'search'];

    public function updatingHid()
    {
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->hid = request('hid', 0);
    }

    public function render()
    {
        $holes_agent = auth()->user()->agent->getHoleIds();

        $holes = Hole::query()
            ->whereIn('id', auth()->user()->agent->getHoleIds());

        $Water_sellers = SellWater::query()
            ->whereIn('hid', $holes_agent)
            /*            ->whereDate('created_at','>',now()->subWeeks(1)->format("Y-m-d"))*/
            ->orderBy('id', 'desc');


        if ($this->hid) $Water_sellers->where('hid', $this->hid);

        return view('livewire.agent.show-water-transactions', [
            'water_sellers' => $Water_sellers->paginate(12),
            'holes' => $holes->get(),
        ]);

    }
}
