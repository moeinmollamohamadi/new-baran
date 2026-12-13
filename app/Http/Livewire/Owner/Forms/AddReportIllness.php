<?php

namespace App\Http\Livewire\Owner\Forms;

use App\Models\File;
use App\Models\IllnessReport;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;
use Livewire\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class AddReportIllness extends Component
{
    use WithFileUploads;

    public $image;
    public $title;
    public $description;
    protected $rules = [

        'title' => 'required|min:3|max:500',
        'image' => 'nullable|image|max:10240',
    ];

    public function store()
    {

        $this->validate();

        if ($this->image instanceof TemporaryUploadedFile) {
            $fid = File::addFile('illness-owner', $this->image->getRealPath());
            $path = File::getFilePath($fid);
        } else {

            $path = $this->image;
        }
        IllnessReport::query()->create([
            'title' => $this->title,
            'des' => $this->description ?? null,
            'owner_id' => SessionManager::getOwnerId(),
            'file_path' => $path,
            'updated_at' => now(),
            'created_at' => now(),
        ]);

        $this->redirectRoute('nOwner.maps');
    }

    public function render()
    {
        return view('livewire.owner.forms.add-report-illness')->layout('layouts.tailwind-owner');
    }
}
