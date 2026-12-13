<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Hole;
use App\Models\Owner;
use App\Models\Piece;
use App\Models\ProductGrowLevel;
use Kavoshgaran\GDD\GDD;
use Livewire\Component;

class EditGrowLevelHole extends Component
{
    public $hole_id;
    public $owners;
    public $hole;
    public $levels;
    public $pieces_select_id=[] ;
    public $selected_product_id = false;
    public $level = 0;

    protected $listeners = ['setDate',];


    public function mount()
    {
        $this->date = now()->toDateString();
        $this->hole_id = request('hole_id');
        $this->hole=Hole::query()->find($this->hole_id);

        if ($this->hole_id&&$this->hole)
            $this->owners=Owner::query()->where('hid',$this->hole_id)->orderBy('DateAbBadi')->get();
        else
            $this->redirectRoute('nAdmin.owners');

    }

    public function PieceSelect($id)
    {
        $piece = Piece::query()->find($id);


        if (isset($piece)) {
            // بررسی اینکه آیا آیتمی با این id قبلاً انتخاب شده یا نه
            $exists = collect($this->pieces_select_id)->contains('id', $id);

            if (!$exists) {
                // اضافه کردن
                $this->pieces_select_id[] = [
                    'id' => $id,
                    'Name' => $piece->Name,
                    'product_id' => $piece->product_id,
                ];
            } else {
                // حذف کردن
                $this->pieces_select_id = array_values(array_filter(
                    $this->pieces_select_id,
                    fn($v) => $v['id'] != $id
                ));
            }
        }

        $grouped = collect($this->pieces_select_id)->groupBy('product_id');

        if ($grouped->count() > 1) {
            // چند مدل محصول داریم ⇒ تضاد وجود داره
            $outlierGroup = $grouped->sortBy(fn($g) => count($g))->first();
            $outlierItem = $outlierGroup[0];

            session()->flash('error', "باغ «{$outlierItem['Name']}» محصول متفاوتی دارد.");

            $this->selected_product_id = false;
        } else {
            // همه محصولات یکسان هستند ⇒ ذخیره کن
            $this->selected_product_id = $grouped->keys()->first(); // همون product_id
            session()->forget('error');
        }


    }
    public function store()
    {
        //dd($this->pieces_select_id);

        $this->validate();
        $text='مرحله رشد  ';
        $text.=ProductGrowLevel::query()->find($this->level)['title'] ?? '--';
        $text.='برای باغ های ';

        foreach ($this->pieces_select_id as $piece_id){
            $piece = Piece::query()->find($piece_id['id']);
            $text.=$piece_id['Name'].' , ';
            $sum_gdd = ProductGrowLevel::query()->find($this->level)['sum_gdd'] ?? 0;

            $piece->update([
                'sum_gdd' => $sum_gdd + 0.0001,
                'gdd_date' => $this->date,
            ]);

            GDD::updateQuietly($piece);

        }
        $text.=' باموفقیت اعمال شد. ';
        $this->pieces_select_id=[];
        $this->selected_product_id=false;
        session()->flash('success', $text);
//        sleep(2);
//        $this->redirectRoute('nAdmin.pieces', ['hid'=>$this->hole_id]);
    }

    public function setDate($unix)
    {
        $this->date = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function updated()
    {
        $this->validate();
    }
    protected function getRules(): array
    {
        return [
            'date' => 'required',
            'level' => 'required',
        ];
    }

    public function render()
    {
        $pieces = Piece::query()
            ->with(['hole', 'owner'])
            ->where('hole_id', $this->hole_id)
            ->orderBy('id', 'desc');

        if ($this->selected_product_id){
            $this->levels= ProductGrowLevel::query()
                ->where('product_id', $this->selected_product_id)
                ->get();

        }

        return view('livewire.admin.forms.edit-grow-level-hole',['pieces'=>$pieces->get()])->layout('layouts.tailwind-admin');
    }
}
