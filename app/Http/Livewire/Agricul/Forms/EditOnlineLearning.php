<?php

namespace App\Http\Livewire\Agricul\Forms;

use App\Models\File;
use App\Models\OnlineLearning;
use Exception;
use Livewire\Component;
use Livewire\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class EditOnlineLearning extends Component
{
    use WithFileUploads;

    public string $title = '';
    public array $content = [];

    public $obj;

    protected $listeners = [];

    public function mount(OnlineLearning $id)
    {
        $this->obj = $id;
        $this->title = $id->title ?? '';
        $this->content = $id->content ?? [];
    }

    public function remItem($i)
    {
        try {
            if ($this->content[$i]['type'] == 'image' && is_numeric($this->content[$i]['image'])) {
                $file = File::query()->find($this->content[$i]['image']);
                if ($file) $file->delete();
            }

            if ($this->content[$i]['type'] == 'video' && is_numeric($this->content[$i]['video'])) {
                $file = File::query()->find($this->content[$i]['video']);
                if ($file) $file->delete();
            }
        } catch (Exception $e) {
        }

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

    public function addTxt()
    {
        $this->content[] = [

            'type' => 'text',
            'align' => 'right',
            'bold' => false,
            'text' => '',
        ];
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

        $this->obj->update([

            'title' => $this->title,
            'content' => $this->content,
            'accepted_at' => null,
            'rejected_at' => null,
            'updated_at' => now(),
        ]);

        $this->redirectRoute('nAgricul.online-learnings');
    }

    public function render()
    {
        return view('livewire.agricul.forms.edit-online-learning', [


        ])
            ->layout('layouts.tailwind-agricul');
    }

    protected function getRules(): array
    {
        $rules = [
            'title' => 'required|string',
        ];

        foreach ($this->content as $i => $c) {

            if ($c['type'] == 'image' && !is_numeric($c['image'])) $rules["content.$i.image"] = 'required|image|max:11000';
            if ($c['type'] == 'video' && !is_numeric($c['video'])) $rules["content.$i.video"] = 'required|mimes:webm,ogg,mp4|max:250000';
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
