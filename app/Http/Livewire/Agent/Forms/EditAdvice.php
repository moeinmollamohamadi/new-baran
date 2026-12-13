<?php

namespace App\Http\Livewire\Agent\Forms;

use App\Models\Advice;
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


        if ($advice->isPublic == 0) {

            $this->category = 'انتخاب ایستگاه ها';
            $this->hole = $advice->getHole;
        }

        if (!$advice->isEditable())
            abort(403, 'متاسفانه زمان ویرایش این توصیه به پایان رسیده است');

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

            $this->advice->text = $this->text;
            $this->advice->start = $this->start_date;
            $this->advice->expire = $this->expire_date;
            $this->advice->agent_id = auth()->user()->agent->id;
            $this->advice->ostan = $this->ostan;
            $this->advice->city = $this->city;
            $this->advice->voice_call = $this->call;
            $this->advice->sms = $this->sms;
            $this->advice->title = $this->title;


            $this->advice->save();

            $this->redirectRoute('nAgent.advices');
            return null;
        }

        $this->advice->text = $this->text;
        $this->advice->start = $this->start_date;
        $this->advice->expire = $this->expire_date;
        $this->advice->agent_id = auth()->user()->agent->id;
        $this->advice->voice_call = $this->call;
        $this->advice->sms = $this->sms;
        $this->advice->title = $this->title;

        $this->advice->save();

        $this->redirectRoute('nAgent.advices');
    }

    public function render()
    {
        return view('livewire.agent.forms.edit-advice', [

        ])
            ->layout('layouts.tailwind-agent');
    }

    protected function getRules(): array
    {
        return [
            'title' => 'required|string',
            'text' => 'required|string',
            'category' => 'required|string',
        ];
    }
}
