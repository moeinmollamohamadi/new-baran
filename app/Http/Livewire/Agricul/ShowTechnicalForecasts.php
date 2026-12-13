<?php

namespace App\Http\Livewire\Agricul;

use App\Models\ForecastAgriculTechnical;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class ShowTechnicalForecasts extends Component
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

    public function delete(ForecastAgriculTechnical $forecast)
    {
        $forecast->delete();
    }

    public function render()
    {
        $forecasts = ForecastAgriculTechnical::query()
            ->with('hole')
            ->where("agricul_id", auth()->user()->agricul->id)
            ->whereDate('date', '>=', today())
            ->orderBy('id', 'desc');

        if ($this->search) {
            $forecasts->where('type', 'like', "%$this->search%");
        }

        return view('livewire.agricul.show-technical-forecasts', [

            'forecasts' => $forecasts->paginate(12),
        ]);

    }
}
