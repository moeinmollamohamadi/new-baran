<?php

namespace App\Http\Livewire\Admin;

use App\Models\Advice;
use App\Models\Hole;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Livewire\WithPagination;

class ShowAdvices extends Component
{
    use WithPagination;

    public $search = '';
    public $hid = null;

    public $filter;
    public $advices_array = [];

    protected $queryString = ['page', 'search', 'hid'];


    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingHid()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->search = '';
    }

    public function addarry(Advice $advice)
    {

        $search = in_array($advice->id, $this->advices_array);

        if (!$search)
            array_push($this->advices_array, $advice->id);
        else
            $this->advices_array = array_filter($this->advices_array, fn($v) => $v != $advice->id);


    }

    public function SelectPending()
    {

        $advices = Advice::query()
            ->where('is_accept', false)
            ->where('is_refused', false)
            ->get();

        foreach ($advices as $advice) {
            $search = in_array($advice->id, $this->advices_array);

            if (!$search)
                array_push($this->advices_array, $advice->id);
            else
                $this->advices_array = array_filter($this->advices_array, fn($v) => $v != $advice->id);

        }

    }

    public function SelectAccepted()
    {

        $advices = Advice::query()
            ->where('is_accept', true)
            ->get();

        foreach ($advices as $advice) {
            $search = in_array($advice->id, $this->advices_array);

            if (!$search)
                array_push($this->advices_array, $advice->id);
            else
                $this->advices_array = array_filter($this->advices_array, fn($v) => $v != $advice->id);

        }

    }

    public function SelectReject()
    {

        $advices = Advice::query()
            ->where('is_refused', true)
            ->get();

        foreach ($advices as $advice) {
            $search = in_array($advice->id, $this->advices_array);

            if (!$search)
                array_push($this->advices_array, $advice->id);
            else
                $this->advices_array = array_filter($this->advices_array, fn($v) => $v != $advice->id);

        }

    }

    public function AllDelete()
    {

        foreach ($this->advices_array as $advice) {
            $ad = Advice::query()->find($advice);
            $this->delete($ad);
        }
        $this->advices_array = [];
    }

    public function delete(Advice $advice)
    {
        Cache::forget('agricul_dashboard' . $advice->agri_id);
        $advice->delete();
    }

    public function AllReject()
    {

        foreach ($this->advices_array as $advice) {
            $ad = Advice::query()->find($advice);
            $this->reject($ad);
        }
        $this->advices_array = [];
    }

    public function reject(Advice $advice)
    {
        $advice->reject();
        Cache::forget('agricul_dashboard' . $advice->agri_id);
        $advice->refresh();
    }

    public function AllAccept()
    {

        foreach ($this->advices_array as $advice) {
            $ad = Advice::query()->find($advice);
            $this->accept($ad);
        }
        $this->advices_array = [];
    }

    public function accept(Advice $advice)
    {
        $advice->accept();
        Cache::forget('agricul_dashboard' . $advice->agri_id);
        $advice->refresh();
    }

    public function render()
    {

        $advices = Advice::query()
            ->orderBy('created_at', 'desc');

        if ($this->search) {
            $advices
                ->where('text', 'like', "%$this->search%");
        }

        if ($this->hid) {
            $advices
                ->where('hole_id', $this->hid);
        }
        if ($this->filter == 1) {
            $advices
                ->where('is_accept', false)
                ->where('is_refused', false);
        } elseif ($this->filter == 2) {
            $advices
                ->where('is_accept', true);
        } elseif ($this->filter == 3) {
            $advices
                ->where('is_refused', true);
        }

        $holes = Hole::query();

        return view('livewire.admin.show-advices')
            ->with('advices', $advices->paginate(30))
            ->with('holes', $holes->cursor())
            ->layout('layouts.tailwind-admin');

    }
}
