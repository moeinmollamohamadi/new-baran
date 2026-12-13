<?php

namespace App\Http\Livewire\Agent;

use App\Models\AgentNafaghe;
use App\Models\Hole;
use App\Models\OwnerNafaghe;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class ShowNafaghe extends Component
{
    use WithPagination;

    public string $search = '';
    public $hid = '';
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->hid = request('hid');
    }

    public function delete(AgentNafaghe $nafaghe)
    {
        OwnerNafaghe::query()->where('Nafaghe_id', $nafaghe->id)->delete();
        $nafaghe->delete();
    }

    public function render()
    {
        $holes = Hole::query()
            ->whereIn('id', auth()->user()->agent->getHoleIds());

        $nafaghes = AgentNafaghe::query()
            ->whereIn('hid', auth()->user()->agent->getHoleIds())
            ->orderBy('id', 'desc');


        if ($this->hid) $nafaghes->where('hid', $this->hid);
        if ($this->search) $nafaghes->where('title', 'like', "%$this->search%");


        return view('livewire.agent.show-nafaghe', [
            'holes' => $holes->get(),
            'nafaghes' => $nafaghes->paginate(12),
        ]);
    }
}
