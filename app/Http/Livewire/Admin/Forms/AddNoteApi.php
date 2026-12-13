<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\CopmpanyApi;
use App\Models\Notes;
use Livewire\Component;

class AddNoteApi extends Component
{
    public $api;                // رکورد کامل API
    public $api_company_id;     // فقط ID
    public $title;
    public $description;

    // Mount: مقداردهی اولیه
    public function mount()
    {
        // گرفتن ID از پارامتر URL
        $this->api_company_id = request('api_company_id');

        // پیدا کردن رکورد API یا 404
        $this->api = CopmpanyApi::findOrFail($this->api_company_id);
    }

    // قوانین اعتبارسنجی
    protected function getRules(): array
    {
        return [
            'title' => 'required|string|max:499',
            'description' => 'required|string|max:1000',
        ];
    }

    // ذخیره یادداشت
    public function store()
    {
        $this->validate();

        // ذخیره در دیتابیس
        Notes::create([
            'title' => $this->title,
            'description' => $this->description,
            'api_company_id' => $this->api_company_id, // ← فقط ID
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // پیام موفقیت (اختیاری)
        session()->flash('message', 'یادداشت با موفقیت ثبت شد.');

        // ریدایرکت به صفحه لیست یادداشت‌ها
        return redirect()->route('nAdmin.notes-api', [
            'api_company_id' => $this->api_company_id
        ]);
    }

    public function render()
    {
        return view('livewire.admin.forms.add-note-api')
            ->layout('layouts.tailwind-admin');
    }
}
