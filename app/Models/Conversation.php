<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function unread(): int
    {
        return $this->messages()->where('user_id', '<>', auth()->id())->whereNull('seen_at')->count();
    }

    public function messages()
    {
        return $this->hasMany(ConversationMessage::class);
    }

    public function hasUnread(): bool
    {
        return $this->messages()->where('user_id', '<>', auth()->id())->whereNull('seen_at')->exists();
    }
}
