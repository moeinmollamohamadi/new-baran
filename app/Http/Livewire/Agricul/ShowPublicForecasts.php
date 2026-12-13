<?php

namespace App\Http\Livewire\Agricul;

use App\Models\ForecastAgriculPublic;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class ShowPublicForecasts extends Component
{
    use WithPagination;

    public string $search = '';
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
    }

    public function delete(ForecastAgriculPublic $forecast)
    {
        $forecast->delete();
    }

    public function render()
    {
        $forecasts = ForecastAgriculPublic::query()
            ->with('hole')
            ->where("agricul_id", auth()->user()->agricul->id)
            ->whereDate('date', '>=', today())
            ->orderBy('id', 'desc');

        if ($this->search) {
            $forecasts->where('text', 'like', "%$this->search%");
        }

        return view('livewire.agricul.show-public-forecasts', [

            'forecasts' => $forecasts->paginate(12),
        ]);

    }
}
