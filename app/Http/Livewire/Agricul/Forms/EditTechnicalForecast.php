<?php

namespace App\Http\Livewire\Agricul\Forms;

use App\Models\ForecastAgriculTechnical;
use Livewire\Component;

class EditTechnicalForecast extends Component
{
    public string $category = 'عمومی';

    public $hole;
    public $forecast;

    public $date = '';

    protected $listeners = ['setDate',];

    public function mount($id)
    {
        $this->forecast = ForecastAgriculTechnical::query()->findOrFail($id);
        $this->hole = $this->forecast->hole;
        $this->category = $this->forecast->type;
        $this->date = $this->forecast->date;
    }

    public function setDate($unix)
    {
        $this->date = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {
        $this->validate();

        $this->forecast->update([
            'date' => $this->date,
            'type' => $this->category,
        ]);

        $this->redirectRoute('nAgricul.technical-forecasts');
    }

    public function render()
    {
        return view('livewire.agricul.forms.edit-technical-forecast', [

        ])
            ->layout('layouts.tailwind-agricul');
    }

    protected function getRules(): array
    {
        return [
            'category' => 'required|string',
        ];
    }
}
