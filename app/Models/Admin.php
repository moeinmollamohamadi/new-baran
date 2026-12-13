<?php

namespace App\Models;

use Carbon\Carbon;
use DateTime;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Admin extends Model
{
    protected $table = 'admins';

    protected $guarded = ['id'];

    protected $casts = [

        'is_active' => 'bool',
    ];

    public function getFullNameAttribute()
    {
        return $this['Name'] . ' ' . $this['Lname'];
    }

    public function getActivationStatusText()
    {
        return $this->is_active ? 'فعال' : 'غیرفعال';
    }

    public function getActivationToggleStatusText()
    {
        return !$this->is_active ? 'فعال' : 'غیرفعال';
    }

    public function toggleActivation()
    {
        $this->update(['is_active' => !$this->is_active]);
    }

    public function lastLogin()
    {
        return $this->user->last_login_at ?? null;
    }

    public function lastActivity()
    {
        return Carbon::createFromTimestamp(DB::table('sessions')->where('user_id', $this->user->id)->orderBy('last_activity', 'desc')->value('last_activity')) ?? new DateTime('-100 year');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'Mobile', 'mobile');
    }

    public function isAdmin()
    {
        return (($user = $this->user) ? $user : new User())->isAdmin();
    }

    public function groups()
    {
        return (($user = $this->user) ? $user : new User())->groups();
    }

    public function hasGroup(Group $group): bool
    {
        return ((($user = $this->user) ? $user : new User()))->hasGroup($group);
    }
}
