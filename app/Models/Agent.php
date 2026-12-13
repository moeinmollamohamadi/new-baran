<?php

namespace App\Models;

use Carbon\Carbon;
use DateTime;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Agent extends Model
{

    protected $guarded = ['id'];

    protected $casts = [

        'is_active' => 'bool',
        'BirthDay' => 'datetime',
    ];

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

    public function getHolesId()
    {
        return Agenthole::query()->where('agent_id', $this->id)->get();
    }

    public function getHoleIds(): array
    {
        return Agenthole::query()->where('agent_id', $this->id)->pluck('hole_id')->toArray();
    }

    public function getHoles()
    {
        return Agenthole::query()->where('agentholes.agent_id', $this->id)->join('holes', 'holes.id', '=', 'agentholes.hole_id')->get();
    }

    public function getHolesCollection()
    {
        return Hole::query()->whereIn('id', Agenthole::query()->where('agent_id', $this->id)->pluck('hole_id'))->get();
    }

    public function findHole($id)
    {
        return $a = Hole::query()->find($id);
    }

    public function getName()
    {
        return $this['Name_Lname'];
    }

    public function getNameAttribute()
    {
        return $this['Name_Lname'];
    }

}
