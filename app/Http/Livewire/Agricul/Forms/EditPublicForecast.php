<?php

namespace App\Http\Livewire\Agricul\Forms;

use App\Models\ForecastAgriculPublic;
use Livewire\Component;

class EditPublicForecast extends Component
{
    public string $text = '';

    public $hole;
    public $forecast;

    public $date = '';

    protected $listeners = ['setDate',];

    public function mount($id)
    {
        $this->forecast = ForecastAgriculPublic::query()->findOrFail($id);
        $this->hole = $this->forecast->hole;
        $this->text = $this->forecast->text;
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
            'text' => $this->text,
            'accepted_at' => Null,
            'rejected_at' => Null,
        ]);

        $this->redirectRoute('nAgricul.public-forecasts');
    }

    public function render()
    {
        return view('livewire.agricul.forms.edit-public-forecast', [

        ])
            ->layout('layouts.tailwind-agricul');
    }

    protected function getRules(): array
    {
        return [
            'text' => 'nullable|string',
        ];
    }
}
