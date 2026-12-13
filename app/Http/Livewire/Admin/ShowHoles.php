<?php

namespace App\Http\Livewire\Admin;

use App\Models\Hole;
use App\Models\Township;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithPagination;

class ShowHoles extends Component
{
    use WithPagination;

    public string $search = '';
    public string $state = '';
    public string $township = '';
    public $townships ;
    public $holesArray ;
    public $name_township ;
    protected $queryString = ['page', 'search'];

    public function calculateSum()
    {
        foreach ($this->holesArray as $Array){
            $id=$Array['id'];
            $area_piecs = \App\Models\Piece::query()->where('hole_id', $id)->sum('area');
            $result = $area_piecs ? round($area_piecs / 10000, 2) : 0;
            $this->holesArray[$id]['area']=$result;
        }

    }
    public function checkDataLogger()
    {

        foreach ($this->holesArray as $id => $item) {

            $hole = Hole::find($id);

            if ($hole) {

                $dataLogger = $hole->get_data_loger();

                if ($dataLogger) {
                    $this->holesArray[$id]['data_logger'] = $dataLogger->code;
                } else {
                    $this->holesArray[$id]['data_logger'] = false;
                }

            }

        }
    }
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingState()
    {
        $this->township=0;
        $this->name_township='همه';
    }

    public function mount()
    {
        $this->holesArray = Hole::query()->pluck('id')->mapWithKeys(function ($id) {
            return [$id => [
                'id' => $id,
                'area' => null,
                'data_logger' => null,
            ]];
        })->toArray();
    }

    public function toggleActivation(Hole $hole)
    {
        $hole->toggleActivation();
    }

    public function toggleVIP(Hole $hole)
    {
        $hole->toggleVIP();
    }

    public function delete(Hole $hole)
    {
//        DB::beginTransaction();
//
//        DB::commit();
    }

    public function render()
    {
//        $this->state = Township::query()->find($this->township)['state'];

        $holes = Hole::query()
            ->orderBy('id','desc')
            ->where(function ($query) {
                $query->where('Name', 'like', "%$this->search%")
                    ->orWhere('Number_Sahrayi', 'like', "%$this->search%")
                    ->orWhere('HoleMobile', 'like', "%$this->search%")
                    ->orWhere('id', 'like', "%$this->search%");
            });

        if ( $this->state ) {
            $this->townships= \App\Models\Township::query()->where('state', $this->state)->get();

            $t = Township::query()
                ->where('state', $this->state)
                ->pluck('id');

            $holes->whereIn('township_id', $t);
        }

        if ( $this->state && $this->township)  {
            $this->name_township=\App\Models\Township::query()->find($this->township)->name;

            $holes->where('township_id', $this->township);
        }

        return view('livewire.admin.show-holes', [

            'holes' => $holes->paginate(50),
        ]);
        // ->layout('nAdmin.layout');

    }
}
