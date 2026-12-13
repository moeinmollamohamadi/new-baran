<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConversationMessage extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            $contact_id = $model->conversation->contact_id;
            if ($contact_id == $model->user_id) $contact_id = $model->conversation->user_id;
            $title = "پیام جدید از " . User::find($contact_id)->name;
            $text = $model->content . "\n" . verta($model->created_at);
            Notification::addInfo($model->user_id, $text, $title, null, date('Y-m-d H:i:s'));
        });
    }

    public function conversation()
    {
        return $this->belongsTo(Conversation::class, 'conversation_id');
    }
}
