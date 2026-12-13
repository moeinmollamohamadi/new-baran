<?php

namespace App\Http\Livewire\Admin;

use App\Models\ForecastAgriculTechnical;
use App\Models\Hole;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Livewire\WithPagination;

class ShowTechnicalForecasts extends Component
{
    use WithPagination;

    public $search = '';
    public $hid;
    public $filter = '';
    public $advices_array = [];
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->search = '';
    }

    public function addarry(ForecastAgriculTechnical $forecast)
    {

        $search = in_array($forecast->id, $this->advices_array);

        if (!$search)
            array_push($this->advices_array, $forecast->id);
        else
            $this->advices_array = array_filter($this->advices_array, fn($v) => $v != $forecast->id);


    }

    public function SelectPending()
    {

        $forecasts = ForecastAgriculTechnical::query()
            ->where('accepted_at', null)
            ->where('rejected_at', null)
            ->get();

        foreach ($forecasts as $forecast) {
            $search = in_array($forecast->id, $this->advices_array);

            if (!$search)
                array_push($this->advices_array, $forecast->id);
            else
                $this->advices_array = array_filter($this->advices_array, fn($v) => $v != $forecast->id);

        }

    }

    public function SelectAccepted()
    {


        $forecasts = ForecastAgriculTechnical::query()
            ->whereNotNull('accepted_at')
            ->get();

        foreach ($forecasts as $forecast) {
            $search = in_array($forecast->id, $this->advices_array);

            if (!$search)
                array_push($this->advices_array, $forecast->id);
            else
                $this->advices_array = array_filter($this->advices_array, fn($v) => $v != $forecast->id);

        }

    }

    public function SelectReject()
    {

        $forecasts = ForecastAgriculTechnical::query()
            ->whereNotNull('rejected_at')
            ->get();

        foreach ($forecasts as $forecast) {
            $search = in_array($forecast->id, $this->advices_array);

            if (!$search)
                array_push($this->advices_array, $forecast->id);
            else
                $this->advices_array = array_filter($this->advices_array, fn($v) => $v != $forecast->id);

        }

    }

    public function AllDelete()
    {

        foreach ($this->advices_array as $forecast) {
            $fo = ForecastAgriculTechnical::query()->find($forecast);
            $this->delete($fo);
        }
        $this->advices_array = [];
    }

    public function delete(ForecastAgriculTechnical $forecast)
    {
        Cache::forget('agricul_dashboard' . $forecast->agricul_id);
        $forecast->delete();
    }

    public function AllReject()
    {
        foreach ($this->advices_array as $forecast) {
            $fo = ForecastAgriculTechnical::query()->find($forecast);
            $this->reject($fo);
        }
        $this->advices_array = [];
    }

    public function reject(ForecastAgriculTechnical $forecast)
    {
        $forecast->reject();
        Cache::forget('agricul_dashboard' . $forecast->agricul_id);
        $forecast->refresh();
    }

    public function AllAccept()
    {
        foreach ($this->advices_array as $forecast) {
            $fo = ForecastAgriculTechnical::query()->find($forecast);
            $this->accept($fo);
        }
        $this->advices_array = [];
    }

    public function accept(ForecastAgriculTechnical $forecast)
    {
        $forecast->accept();
        Cache::forget('agricul_dashboard' . $forecast->agricul_id);
        $forecast->refresh();
    }

    public function render()
    {
        $forecasts = ForecastAgriculTechnical::query()
            ->orderBy('created_at', 'desc')
            ->with(['hole', 'agricul']);

        if ($this->search) {
            $forecasts
                ->where('type', 'like', "%$this->search%");
        }
        if ($this->hid) {
            $forecasts
                ->where('hole_id', $this->hid);
        }

        if ($this->filter == 1) {
            $forecasts
                ->where('accepted_at', null)
                ->where('rejected_at', null);
        } elseif ($this->filter == 2) {
            $forecasts
                ->whereNotNull('accepted_at');

        } elseif ($this->filter == 3) {
            $forecasts
                ->whereNotNull('rejected_at');
        }
        $holes = Hole::query();

        return view('livewire.admin.show-technical-forecasts', [
            'forecasts' => $forecasts->paginate(30),
        ])->with('holes', $holes->cursor())
            ->layout('layouts.tailwind-admin');

    }
}
