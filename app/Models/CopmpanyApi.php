<?php

namespace App\Models;

use App\Events\Admin\APIHoleAdded;
use App\Events\Admin\APIHoleRemoved;
use Carbon\Carbon;
use DateTime;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CopmpanyApi extends Model
{
    protected $table = "api_company";

    protected $guarded = ['id'];

    protected $casts = [

        'is_active' => 'boolean',
        'expire_date' => 'date',
        'start_date' => 'date',
    ];

    public static function generateKey()
    {
        return Hash::make(sha1(time()));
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
        return $this->belongsTo(User::class, 'contact_mobile', 'mobile');
    }

    public function getStatusText()
    {
        return $this->is_active == 1 ? 'فعال' : 'غیرفعال';
    }

    public function getToggleStatusText()
    {
        return $this->is_active == 0 ? 'فعال' : 'غیرفعال';
    }

    public function toggleStatus()
    {
        $this->update(['is_active' => $this->is_active ? 0 : 1]);
    }

    public function getExpireDateText()
    {
        return verta($this->expire_date)->formatDifference();
    }

    public function getHoleIds()
    {
        return CopmpanyHoles::query()->where('company_id', $this->id)->pluck('hole_id')->toArray() ?? [];
    }
    public function getHolecount()
    {
        return CopmpanyHoles::query()->where('company_id', $this->id)->pluck('hole_id')->count() ?? 0;
    }

    public function updateHoles(array $newList)
    {

        $preList = CopmpanyHoles::query()
            ->where('company_id', $this->id)
            ->pluck('hole_id')
            ->toArray();

        $removed = CopmpanyHoles::query()->where('company_id', $this->id)
            ->whereNotIn('hole_id', $newList)
            ->get();

        foreach ($removed as $item) {

            $hole = Hole::query()->where('id', $item->hole_id)->first();

            if ($hole) {
                event(new APIHoleRemoved($this->id, $item->hole_id));
                $item->delete();
            }
        }

        foreach ($newList as $hid) {

            if (in_array($hid, $preList)) continue;

            CopmpanyHoles::create([
                'company_id' => $this->id,
                'hole_id' => $hid,
                'is_active' => 0,
            ]);

            event(new APIHoleAdded($this->id, $hid));
        }
    }
    public function getFullNameAttribute()
    {
        return $this->name . ($this->contact_name ? " ({$this->contact_name})" : '');
    }
}
