<?php

namespace App\Http\Livewire\Agent;

use App\Models\Advice;
use App\Models\Hole;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class ShowAdvices extends Component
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

    public function delete(Advice $advice)
    {
        $advice->delete();
    }

    public function render()
    {
        $advices = Advice::query()
            ->where('is_accept', 1)
            ->orWhere("agent_id", auth()->user()->agent->id)
            ->whereIn('hole_id',auth()->user()->agent->getHoleIds())
            ->whereDate('expire', '>=', today())
            ->orderBy('id', 'desc');

        if ($this->search) {
            $advices->where('text', 'like', "%$this->search%");
        }


        $holes = Hole::query()
            ->whereIn('id', auth()->user()->agent->getHoleIds());
        if ($this->hid) $advices->where('hole_id', $this->hid);


        return view('livewire.agent.show-advices', [

            'advices' => $advices->paginate(12),
            'holes' => $holes->get(),
        ]);

    }
}
