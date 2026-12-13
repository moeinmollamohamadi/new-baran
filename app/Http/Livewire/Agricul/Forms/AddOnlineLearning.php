<?php

namespace App\Http\Livewire\Agricul\Forms;

use App\Events\OnlineLearning\OnlineLearningAdded;
use App\Models\File;
use App\Models\OnlineLearning;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Livewire\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use function auth;

class AddOnlineLearning extends Component
{
    use WithFileUploads;

    public string $title = '';
    public array $content = [];

    protected $listeners = [];

    public function mount()
    {
        $this->addTxt();
    }

    public function addTxt()
    {
        $this->content[] = [

            'type' => 'text',
            'align' => 'right',
            'bold' => false,
            'text' => '',
        ];
    }

    public function remItem($i)
    {
        array_splice($this->content, $i, 1);
    }

    public function handleSortOrderChange($order)
    {
        $ordered = [];

        foreach ($order as $o) {

            $ordered[] = $this->content[$o];
        }

        $this->content = $ordered;
    }

    public function rightItem($i)
    {
        $this->content[$i]['align'] = 'right';
    }

    public function leftItem($i)
    {
        $this->content[$i]['align'] = 'left';
    }

    public function centerItem($i)
    {
        $this->content[$i]['align'] = 'center';
    }

    public function boldItem($i)
    {
        $this->content[$i]['bold'] = !$this->content[$i]['bold'];
    }

    public function addImg()
    {
        $this->content[] = [

            'type' => 'image',
            'align' => 'right',
            'image' => null,
        ];
    }

    public function addVid()
    {
        $this->content[] = [

            'type' => 'video',
            'align' => 'right',
            'video' => null,
        ];
    }

    public function updated()
    {
        $this->validate();
    }

    public function getFileUrl($fid)
    {
        return File::getFileUrl($fid);
    }

    public function store()
    {
        $this->validate();

        foreach ($this->content as $i => $item) {

            if ($item['type'] == 'image' && $item['image'] instanceof TemporaryUploadedFile) {
                $this->content[$i]['image'] = File::addFile('online-learning-img', $item['image']->getRealPath());
            }

            if ($item['type'] == 'video' && $item['video'] instanceof TemporaryUploadedFile) {
                $this->content[$i]['video'] = File::addFile('online-learning-vid', $item['video']->getRealPath());
            }
        }

        $onlineLearning = OnlineLearning::query()
            ->create([

                'title' => $this->title,
                'content' => $this->content,
                'agricul_id' => auth()->user()->agricul->id,
            ]);

        event(new OnlineLearningAdded($onlineLearning->id));

        Cache::forget('agricul_dashboard' . auth()->user()->agricul->id);
        $this->redirectRoute('nAgricul.online-learnings');
    }

    public function render()
    {
        return view('livewire.agricul.forms.add-online-learning', [


        ])
            ->layout('layouts.tailwind-agricul');
    }

    protected function getRules(): array
    {
        $rules = [
            'title' => 'required|string',
        ];

        foreach ($this->content as $i => $c) {

            if ($c['type'] == 'image') $rules["content.$i.image"] = 'required|image|max:11000';
            if ($c['type'] == 'video') $rules["content.$i.video"] = 'required|mimes:webm,ogg,mp4|max:250000';
            if ($c['type'] == 'text') $rules["content.$i.text"] = 'required|string';
        }

        return $rules;
    }

    protected function validationAttributes(): array
    {

        $attrs = [
            'title' => 'عنوان',
        ];

        foreach ($this->content as $i => $c) {

            if ($c['type'] == 'image') $attrs["content.$i.image"] = 'تصویر';
            if ($c['type'] == 'video') $attrs["content.$i.video"] = 'ویدئو';
            if ($c['type'] == 'text') $attrs["content.$i.text"] = 'متن';
        }

        return $attrs;
    }
}
