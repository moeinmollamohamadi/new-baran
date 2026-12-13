<?php

namespace App\Http\Livewire\Admin\Forms;

use
    App\Events\Admin\HoleGifUpdated;
use App\Events\Admin\HoleVideoUpdated;
use App\Events\Admin\HoleVoiceUpdated;
use App\Models\File;
use App\Models\Hole;
use App\Models\Township;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class EditHoleMedia extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $hole;
    public $township;

    public $gif = '';
    public $voice = '';
    public $gifImg;
    public $voiceImg;
    public $gif_text = '';
    public $video = '';
    public $videoImg;

//    public function mount(Hole $hole)
//    {
//
//        $this->hole = $hole;
//        $this->gif = File::getFileUrl($hole->gif_file_id);
//        $this->video = File::getFileUrl($hole->video_file_id);
//        $this->voice = File::getFileUrl($hole->voice_file_id);
//        $this->gif_text = $hole->gif_text;
//        $this->township_id = $this->hole->township_id;
//
//        $this->township = Township::query()->find($this->hole->township_id);
//    }
//    public function mount(Hole $hole)
//    {
//        $this->hole = $hole;
//
//        $this->gif = $hole->gif_file_id ? File::getFileUrl($hole->gif_file_id) : null;
//        $this->voice = $hole->voice_file_id ? File::getFileUrl($hole->voice_file_id) : null;
//        $this->video = $hole->video_file_id ? File::getFileUrl($hole->video_file_id) : null;
//
//        $this->gif_text = $hole->gif_text;
//        $this->township_id = $hole->township_id;
//
//        $this->township = $hole->township_id ? Township::find($hole->township_id) : null;
//    }
    public function mount(Hole $hole)
    {
        $this->hole = $hole;

        $this->gif_text = $hole->gif_text;
        $this->township_id = $hole->township_id;
        $this->township = $hole->township_id ? Township::find($hole->township_id) : null;

        // مقداردهی URL فایل‌ها
        $this->updateMediaUrls();
    }

    public function updateMediaUrls()
    {
        $timestamp = now()->timestamp;

        $this->gif = $this->hole->gif_file_id ? File::getFileUrl($this->hole->gif_file_id) . "?t={$timestamp}" : null;
        $this->voice = $this->hole->voice_file_id ? File::getFileUrl($this->hole->voice_file_id) . "?t={$timestamp}" : null;
        $this->video = $this->hole->video_file_id ? File::getFileUrl($this->hole->video_file_id) . "?t={$timestamp}" : null;
    }




    public function getRules()
    {
        return [

            'gifImg' => 'nullable|image:gif',
            'gif_text' => 'nullable|string',
            'videoImg' => 'nullable|mimes:mp4,wmv',
            'voiceImg' => 'nullable|file|max:10240',
        ];
    }

    public function updated()
    {

        $this->validate();

    }

    public function deleteGif()
    {

        DB::table('holes')
            ->where('id', $this->hole->id)
            ->update(['gif_file_id' => null]);

        $this->gif = null;
        $this->gifImg = null;
    }

    public function sameTownship()
    {
        Hole::query()
            ->where('township_id', $this->hole->township_id)
            ->update([
                'gif_file_id' => $this->hole->gif_file_id,
                'gif_text' => $this->gif_text,
                'user_id_gif' => auth()->user()->admin->id,

            ]);

        $this->emit('township_samed');
    }

    public function sameProvince()
    {
        Hole::query()
            ->whereIn('township_id', Township::query()->where('state', $this->township->state)->pluck('id'))
            ->update([
                'gif_file_id' => $this->hole->gif_file_id,
                'gif_text' => $this->gif_text,
                'user_id_gif' => auth()->user()->admin->id,
            ]);
        $this->emit('province_samed');
    }

    public function sameAll()
    {
        Hole::query()
            ->update([
                'gif_file_id' => $this->hole->gif_file_id,
                'gif_text' => $this->gif_text,
                'user_id_gif' => auth()->user()->admin->id,
            ]);
        $this->emit('all_samed');
    }

// ===== Bulk update voice =====
    public function sameTownshipVoice()
    {
        Hole::query()
            ->where('township_id', $this->hole->township_id)
            ->update([
                'voice_file_id' => $this->hole->voice_file_id,
//                'user_id_voice' => auth()->user()->admin->id,
            ]);

        $this->emit('township_voice_samed');
    }

    public function sameProvinceVoice()
    {
        Hole::query()
            ->whereIn('township_id', Township::query()->where('state', $this->township->state)->pluck('id'))
            ->update([
                'voice_file_id' => $this->hole->voice_file_id,
//                'user_id_voice' => auth()->user()->admin->id,
            ]);

        $this->emit('province_voice_samed');
    }

    public function sameAllVoice()
    {
        Hole::query()
            ->update([
                'voice_file_id' => $this->hole->voice_file_id,
//                'user_id_voice' => auth()->user()->admin->id,
            ]);

        $this->emit('all_voice_samed');
    }


    public function deleteVid()
    {
        $this->hole->update([
            'video_file_id' => null,
        ]);
        $this->video = null;
        $this->videoImg = null;
    }

    public function deleteVoice()
    {
        $this->hole->update([
            'voice_file_id' => null,
        ]);
        $this->voice = null;
        $this->voiceImg = null;
    }

//    public function store()
//    {
//
//        $this->validate();
//
//        $gifFileId = $this->gifImg ? File::addFile('hole-gif', $this->gifImg->path()) : $this->hole->gif_file_id;
//        $voiceFileId = $this->voiceImg ? File::addFile('hole-voice', $this->voiceImg->path()) : $this->hole->voice_file_id;
//        $videoFileId = $this->videoImg ? File::addFile('hole-video', $this->videoImg->path()) : $this->hole->video_file_id;
//
//        DB::table('holes')
//            ->where('id', $this->hole->id)
//            ->update(
//                [
//                    'gif_file_id' => $gifFileId,
//                    'voice_file_id' => $voiceFileId,
//                    'gif_text' => $this->gif_text,
//                    'video_file_id' => $videoFileId,
////                    'user_id_gif' => auth()->user()->admin->id,
//                ]
//            );
//
//        if ($this->gifImg) event(new HoleGifUpdated($this->hole->id));
//        if ($this->videoImg) event(new HoleVideoUpdated($this->hole->id));
//        if ($this->voiceImg) event(new HoleVoiceUpdated($this->hole->id));
//        $this->gif = File::getFileUrl($gifFileId);
//        $this->voice = File::getFileUrl($voiceFileId);
//        $this->video = File::getFileUrl($videoFileId);
//
//        $this->gifImg = null;
//        $this->videoImg = null;
//        $this->voiceImg = null;
//
//        $this->emitSelf('saved');
//        $this->hole->refresh();
//    }
    public function store()
    {
        $this->validate([
            'gifImg'   => 'nullable|image|max:10240',
            'voiceImg' => 'nullable|file|max:10240',
            'videoImg' => 'nullable|file|max:51200',
            'gif_text' => 'nullable|string|max:255',
        ]);

        // آپلود فایل‌ها فقط اگر وجود داشته باشند
        $gifFileId   = $this->gifImg   ? \App\Models\File::addFile('hole-gif', $this->gifImg->path())   : null;
        $voiceFileId = $this->voiceImg ? \App\Models\File::addFile('hole-voice', $this->voiceImg->path()) : null;
        $videoFileId = $this->videoImg ? \App\Models\File::addFile('hole-video', $this->videoImg->path()) : null;

        // آماده کردن داده برای آپدیت
        $updateData = [
            'gif_text' => $this->gif_text,
        ];

        if ($gifFileId)   $updateData['gif_file_id']   = $gifFileId;
        if ($voiceFileId) $updateData['voice_file_id'] = $voiceFileId;
        if ($videoFileId) $updateData['video_file_id'] = $videoFileId;

        // آپدیت مدل
        $this->hole->update($updateData);

        // emit برای Livewire
        if ($gifFileId)   $this->emit('holeGifUpdated', $this->hole->id);
        if ($voiceFileId) $this->emit('holeVoiceUpdated', $this->hole->id);
        if ($videoFileId) $this->emit('holeVideoUpdated', $this->hole->id);

        // دریافت URL فایل‌ها
        $this->gif   = $gifFileId   ? \App\Models\File::getFileUrl($gifFileId)   : $this->gif;
        $this->voice = $voiceFileId ? \App\Models\File::getFileUrl($voiceFileId) : $this->voice;
        $this->video = $videoFileId ? \App\Models\File::getFileUrl($videoFileId) : $this->video;

        // پاکسازی متغیرهای موقت
        $this->gifImg   = null;
        $this->voiceImg = null;
        $this->videoImg = null;

        // ریفرش مدل و emit
        $this->hole->refresh();
        $this->emitSelf('saved');
    }
}
