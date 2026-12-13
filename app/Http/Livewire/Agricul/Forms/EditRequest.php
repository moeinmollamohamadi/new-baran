<?php

namespace App\Http\Livewire\Agricul\Forms;

use App\Models\File;
use App\Models\ListRequest;
use App\Models\ListResponse;
use Livewire\Component;
use Livewire\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class EditRequest extends Component
{
    use WithFileUploads;

    public string $text = '';

    public $image = null;
    public $resp = null;
    public $req = null;

    protected $listeners = [];

    public function mount(ListRequest $id)
    {
        $id->isSeen = 1;
        $id->is_anwsered = 1;
        $id->save();

        $this->req = $id;
        $resp = ListResponse::query()->where('reqid', $id->id)->first();

        if ($resp) {

            $this->text = $resp->txtres;
            $this->image = $resp->file_add;
            $this->resp = $resp;
        }
    }

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {
        $this->validate();

        if ($this->image instanceof TemporaryUploadedFile) {
            $fid = File::addFile('agricul-request-resp', $this->image->getRealPath());
            $path = File::getFilePath($fid);
        } else {

            $path = $this->image;
        }

        if ($this->resp) {

            $this->resp->update([

                'txtres' => $this->text,
                'file_add' => $path,
            ]);
        } else {

            ListResponse::query()
                ->create([

                    'txtres' => $this->text,
                    'file_add' => $path,
                    'reqid' => $this->req->id,
                ]);
        }

        /*        $this->id->is_anwsered = 1;
                $this->id->save();*/

        $this->redirectRoute('nAgricul.requests');
    }

    public function render()
    {
        return view('livewire.agricul.forms.edit-request', [


        ])
            ->layout('layouts.tailwind-agricul');
    }

    protected function getRules(): array
    {
        $rules = [
            'text' => 'required|string',
        ];

        if ($this->image && !is_string($this->image)) $rules["image"] = 'nullable|image|max:10000';

        return $rules;
    }

    protected function validationAttributes(): array
    {

        return [
            'title' => 'عنوان',
            'image' => 'تصویر',
        ];
    }
}
