<?php

namespace App\Http\Livewire\Agricul\Forms;

use App\Models\Advice;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use function auth;

class EditAdvice extends Component
{
    public string $text = '';
    public string $category = 'انتخاب شهر';

    public $sms = true;
    public $call = false;
    public $advice;

    public $start_date = '';
    public $expire_date = '';

    public $ostan = null;
    public $city = null;
    public $hole = null;
    public $title = null;
    public $title_id = null;
    public $show_other_title = 0;
    public $other_title = null;


    protected $listeners = ['setExpireDate', 'setStartDate'];

    public function mount(Advice $advice)
    {
        $this->advice = $advice;

        $this->text = $advice->text;
        $this->start_date = $advice->start;
        $this->expire_date = $advice->expire;
        $this->call = $advice->voice_call;
        $this->sms = $advice->sms;
        $this->ostan = $advice->osta;
        $this->city = $advice->city;
        $this->title = $advice->title;
        $this->other_title = $advice->other_title;
        $this->title_id = $advice->title_id ? $advice->title_id : 'other_title';

        if ($advice->isPublic == 0) {

            $this->category = 'انتخاب ایستگاه ها';
            $this->hole = $advice->getHole;
        }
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

        if ($this->category == 'انتخاب شهر') {
            $this->advice->is_accept = 0;
            $this->advice->is_refused = 0;

            $this->advice->text = $this->text;
            $this->advice->start = $this->start_date;
            $this->advice->expire = $this->expire_date;
            $this->advice->agri_id = auth()->user()->agricul->id;
            $this->advice->ostan = $this->ostan;
            $this->advice->city = $this->city;
            $this->advice->voice_call = $this->call;
            $this->advice->sms = $this->sms;
            $this->advice->title = $this->title;
            $this->advice->title_id = ($this->title_id == 'other_title') ? 0 : $this->title_id;
            $this->advice->other_title = $this->other_title;


            $this->advice->save();

            $this->redirectRoute('nAgricul.advices');
            return null;
        }

        $this->advice->text = $this->text;
        $this->advice->is_accept = 0;
        $this->advice->is_refused = 0;
        $this->advice->start = $this->start_date;
        $this->advice->expire = $this->expire_date;
        $this->advice->agri_id = auth()->user()->agricul->id;
        $this->advice->voice_call = $this->call;
        $this->advice->sms = $this->sms;
        $this->advice->title = $this->title;
        $this->advice->title_id = ($this->title_id == 'other_title') ? 0 : $this->title_id;
        $this->advice->other_title = $this->other_title;

        $this->advice->save();

        Cache::forget('agricul_dashboard');
        $this->redirectRoute('nAgricul.advices');
    }

    public function render()
    {
        if ($this->title_id == 'other_title')
            $this->show_other_title = 1;
        else
            $this->show_other_title = 0;


        return view('livewire.agricul.forms.edit-advice', [

            'holeList' => auth()->user()->agricul->getHoles(),

        ])
            ->layout('layouts.tailwind-agricul');
    }

    protected function getRules(): array
    {
        if ($this->title_id == 'other_title')
            return [
                'text' => 'required|string',
                'category' => 'required|string',
                'other_title' => 'required|string',
                'title_id' => 'required',

            ];
        else
            return [
                'text' => 'required|string',
                'category' => 'required|string',
                'title_id' => 'required',
            ];

    }
}
