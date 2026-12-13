<?php

namespace App\Models;

use Carbon\Carbon;
use DateTime;
use Hekmatinasser\Verta\Verta;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Kavoshgaran\Notification\NotificationMaker;

class Agricul extends Model
{
    protected $table = 'agriculs';

    protected $guarded = ['id'];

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
        return Agrihole::query()->where('agid', $this->id)->get();
    }

    public function getHoleIds()
    {

        $hid = Agrihole::query()
            ->where('agid', $this->id)
            ->pluck('hid')
            ->toArray();
        if ($hid)
            return $hid;
        else
            return null;

    }

    public function getHoles()
    {
        return Agrihole::query()->where('agid', $this->id)->join('holes', 'holes.id', '=', 'agriholes.hid')->get();
    }

    public function getHolesCollection()
    {
        return Hole::query()->whereIn('id', Agrihole::query()->where('agid', $this->id)->pluck('hid'))->get();
    }

    public function updateHoles(array $hids)
    {
        DB::beginTransaction();

        $oldones = Agrihole::query()
            ->where('agid', $this->id)
            ->pluck('hid')
            ->toArray();

        Agrihole::query()->where('agid', $this->id)->whereNotIn('hid', $hids)->delete();

        foreach ($hids as $hid) {

            if (in_array($hid, $oldones)) continue;

            Agrihole::create([

                'agid' => $this->id,
                'hid' => $hid,
            ]);

            $hole = Hole::query()->find($hid);

            foreach ($hole->owners as $owner)
                NotificationMaker::make($owner->user->id, 2041, "{$this->getName()} کارشناس ایستگاه {$hole->Name} شد.")->register();

            NotificationMaker::make($this->user->id, 2044, "سلام شما به عنوان کارشناس ایستگاه {$hole->Name} انتصاب داده شدید.")->register();

        }

        DB::commit();
    }

    public function getName()
    {
        $name = $this->Name ?? '';
        $name .= ' ';
        $name .= $this->Lname ?? '';

        return $name;
    }

    public function findHole($id)
    {
        return $a = Hole::query()->find($id);
    }

    public function getOneHole($id)
    {
        $hole = Agrihole::query()->where('agid', $id)->first();
        $hole = Hole::query()->find($hole->hid);
        return $hole;
    }


    public function lastDrop($id)
    {
        if ($drops = DropHole::query()->where('agid', $id)->latest('id')->first()) {
            Verta::setStringformat('Y/n/j');
            $time = Verta::instance($drops->created_at);
            return $time;
        } else {
            return 'تا ب حال آفتی ثبت نشده';
        }
    }

    public function lastDropDays($id)
    {
        if ($drops = DropHole::query()->where('agid', $id)->latest('id')->first()) {

            return now()->diffInDays($drops->created_at) . " روز پیش";
        } else {
            return 'هرگز';
        }
    }

    public function Drops($id)
    {
        if ($drops = DropHole::query()->where('agid', $id)->get()) {
            return $drops;
        } else {
            return 'تا ب حال آفتی ثبت نشده';
        }
    }

    public function lastAdvice($id)
    {
        if ($advice = Advice::query()->where('agri_id', $id)->latest('id')->first()) {
            Verta::setStringformat('Y/n/j');
            $time = Verta::instance($advice->created_at);
            return $time;
        } else {
            return 'تا ب حال توصیه ای ثبت نشده';
        }
    }

    public function lastAdviceDays($id)
    {
        if ($advice = Advice::query()->where('agri_id', $id)->latest('id')->first()) {
            return now()->diffInDays($advice->created_at) . " روز پیش";
        } else {
            return 'هرگز';
        }
    }

    public function Advices($id)
    {
        if ($advice = Advice::query()->where('agri_id', $id)->orderBy('id', 'desc')->paginate('8')) {
            return $advice;
        } else {
            return 'تا ب حال توصیه ای ثبت نشده';
        }
    }

    public function payments()
    {

        return $this->hasMany(AgricalPayment::class);
    }

    public function getFullName()
    {

        return $this->Name . " " . $this->Lname;
    }

    public function township()
    {
        $township = Township::query()->find($this->township_id);
        if (isset($township))
            return " {$township->state}, {$township->name}";
        else
            return 'ثبت نشده';

        /*        3040718037
                1677727*/
    }

    public function CountAdvices()
    {
        $count = Advice::query()->where('agri_id', $this->id)->count();

        if ($count) {
            return $count;
        }

        return 0;
    }

    public function CountOnlineLearning()
    {
        $count = OnlineLearning::query()->where("agricul_id", $this->id)->count();

        if ($count) {
            return $count;
        }

        return 0;
    }

    public function CountForecastAgriculPublic()
    {
        $count = ForecastAgriculPublic::query()
            ->where("agricul_id", $this->id)->count();

        if ($count) {
            return $count;
        }

        return 0;
    }

    public function ForecastAgriculTechnical()
    {
        $count = ForecastAgriculPublic::query()
            ->where("agricul_id", $this->id)->count();

        if ($count) {
            return $count;
        }

        return 0;
    }


}
