<?php

namespace App\Http\Livewire\Agricul\Forms;

use App\Events\Advice\AdviceAdded;
use App\Models\Advice;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use function auth;

class AddAdvice extends Component
{
    public string $text = '';
    public string $category = 'انتخاب ایستگاه';

    public $sms = true;
    public $call = false;

    public $holes = [];

    public $start_date = '';
    public $expire_date = '';

    public $ostan = 32;
    public $city = 8;
    public $title = null;
    public $title_id = null;
    public $show_other_title = 0;
    public $other_title = null;
    public $link =null;

    protected $listeners = ['setExpireDate', 'setStartDate'];

    public function mount()
    {

        $holes = auth()->user()->agricul->getHoles();

        foreach ($holes as $hole) {

            $this->holes[$hole['hid']] = false;
        }

        $this->start_date = today()->toDateString();
        $this->expire_date = today()->toDateString();


    }

    public function setStartDate($unix)
    {
        $this->start_date = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function setExpireDate($unix)
    {
        $this->expire_date = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {
        $this->validate();

        $agent_id = auth()->user()->agricul->id;

        Cache::forget('agricul_dashboard' . $agent_id);

        if ($this->category == 'انتخاب شهر') {

            $advice = new Advice();

            $advice->text = $this->text;
            $advice->link = $this->link;
            $advice->start = $this->start_date;
            $advice->expire = $this->expire_date;
            $advice->agri_id = $agent_id;
            $advice->isPublic = 1;
            $advice->ostan = $this->ostan;
            $advice->city = $this->city;
            $advice->is_accept = 0;
            $advice->is_refused = 0;
            $advice->voice_call = $this->call;
            $advice->sms = $this->sms;
            $advice->title = $this->title;
            $advice->title_id = ($this->title_id == 'other_title') ? 0 : $this->title_id;
            $advice->other_title = $this->other_title;

            $advice->save();

            event(new AdviceAdded($advice->id));

            $this->redirectRoute('nAgricul.advices');
            return null;
        }

        $advices_data = [];

        foreach ($this->holes as $hid => $v) {


            if ($v) {

                $advices_data[] = [
                    'text' => $this->text,
                    'link'=> $this->link,
                    'start' => $this->start_date,
                    'expire' => $this->expire_date,
                    'agri_id' => $agent_id,
                    'hole_id' => $hid,
                    'isPublic' => 0,
                    'is_accept' => 0,
                    'is_refused' => 0,
                    'voice_call' => $this->call,
                    'sms' => $this->sms,
                    'title' => $this->title,
                    'title_id' => ($this->title_id == 'other_title') ? 0 : $this->title_id,
                    'other_title' => $this->other_title,
                ];
            }

        }

        dispatch(function () use ($advices_data) {
            foreach ($advices_data as $data) {

                $advice = Advice::query()->create($data);

                event(new AdviceAdded($advice->id));
            }
        });

        $this->redirectRoute('nAgricul.advices');
    }

    public function render()
    {

        if ($this->title_id == 'other_title') $this->show_other_title = 1;

        return view('livewire.agricul.forms.add-advice', [

            'holeList' => auth()->user()->agricul->getHoles(),
        ])
            ->layout('layouts.tailwind-agricul');
    }

    protected function getRules(): array
    {
        if ($this->title_id == 'other_title')
            return [
                'title_id' => 'required',
                'text' => 'required|string',
                'category' => 'required|string',
                'holes.*' => 'required',
                'other_title' => 'required|string',
            ];
        else
            return [
                'title_id' => 'required|numeric',
                'text' => 'required|string',
                'category' => 'required|string',
                'holes.*' => 'required',
            ];

    }
}
