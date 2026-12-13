<?php

namespace App\Http\Livewire\Agent;

use App\Models\LikeOnlineLearning;
use App\Models\OnlineLearning;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class ShowOnlineLearnings extends Component
{
    use WithPagination;

    /*    protected $paginationTheme = 'tailwind-links';*/
    public string $search = '';
    protected $queryString = ['page'];
    protected $listeners = ['like', 'Dis_like'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
    }

    public function like(OnlineLearning $ol)
    {

        LikeOnlineLearning::create([
            'agent_id' => auth()->user()->agent->id,
            'ol_id' => $ol->id,
        ]);
        $ol->increment('like_number');
    }

    public function Dis_like(OnlineLearning $ol)
    {

        LikeOnlineLearning::query()->where('agent_id', auth()->user()->agent->id)->where('ol_id', $ol->id)->delete();
        $ol->decrement('like_number');
    }

//    public function delete(Advice $advice)
//    {
//        $advice->delete();
//    }


    public function render()
    {

        $onlineLearnings = OnlineLearning::query()
            ->orderBy('id', 'desc');

        if ($this->search) {
            $onlineLearnings->where('content', 'like', "%$this->search%");
        }

        return view('livewire.agent.show-online-learnings', [

            'onlineLearnings' => $onlineLearnings->paginate(12),
        ]);

    }
}
