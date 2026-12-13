<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Agricul;
use App\Models\Agrihole;
use App\Models\Hole;
use App\Models\Product;
use App\Models\TaskScheduleSystem;
use App\Models\TaskScheduleSystemProduct;
use Livewire\Component;

class AddProductsTasksScheduleSystem extends Component
{
    public $products_arr = [];
    public $hole_id;
    public $search = '';
    public $task = '';

    protected $queryString = ['search'];


    public function mount(TaskScheduleSystem $task)
    {
        $this->task=$task;

        foreach (Product::query()->get() as $i => $pro){
            $task_product = TaskScheduleSystemProduct::query()->where('task_id',$this->task->id);
            $this->products_arr[$i] = [
                'id' => $pro->id,
                'Name' => $pro->Name,
                'Type' => $pro->Type,
                'check' => $task_product->where('product_id',$pro->id)->first()?true:false,
            ];
        }


    }

    public function store()
    {
        $text=' عملیات انتصاب محصول ';
        $sesson=false;
        TaskScheduleSystemProduct::query()->where('task_id', $this->task->id)->delete();
        foreach ($this->products_arr as $i => $pro_arr){
            if ($pro_arr['check']) {
                $text.=$pro_arr['Name'];
                $text.=' - ';
                $text.=$pro_arr['Type'];
                $text.=' ، ';
                $sesson=true;

                TaskScheduleSystemProduct::query()->create([
                    'task_id'    => $this->task->id,
                    'product_id' => $pro_arr['id'],
                    'updated_at' => now(),
                    'created_at' => now(),

                ]);
            }
            $pro_arr['check']=false;
        }
        if ($sesson){
            $text.='به عملیات ';
            $text.=$this->task->title;
            $text.=' با موفقیت انجام شد.';
            session()->flash('accepted', $text);

        }

    }

    public function render()
    {

        if ($this->search)
        {}
        $task_products = TaskScheduleSystemProduct::query()->where('task_id',$this->task->id)->get();

        return view('livewire.admin.forms.add-products-tasks-schedule-system',['task_products'=>$task_products])->layout('layouts.tailwind-admin');
    }
}
