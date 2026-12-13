<?php

namespace App\Models;

use App\Events\Advice\AdviceAccepted;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Kavoshgaran\Session\SessionManager;

class Advice extends Model
{

    protected $table = 'advices';

    protected $guarded = ['id'];

    protected $perDayColumn = 'created_at';

    protected $casts = [

        'is_accept' => 'bool',
        'is_refused' => 'bool',
        'voice_call' => 'bool',
        'sms' => 'bool',
        'isPublic' => 'bool',
    ];

    public function accept()
    {
        if ($this->is_accept) return;

        DB::beginTransaction();

        if ($this->shouldPay()) {

            $item = SystemInvoiceItem::query()->where('title', 'like', '%ثبت توصیه%')->first();

            if (!$item) return;

            $user_id = 0;

            if ($this->agent_id) $user_id = $this->agent->user->id;
            if ($this->agri_id) $user_id = $this->agricul->user->id;

            if (!$user_id) return;

//            InvoiceItem::addSystemItem($item, $user_id, 1, InvoiceItem::TYPE_BUY);
            InvoiceItem::addItem($user_id, 'توصیه کشاورزی', 'عدد', 100000, 1, InvoiceItem::TYPE_BUY);
        }

        $this->update(['is_accept' => true]);

        DB::commit();

        event(new AdviceAccepted($this->id));
    }

    public function shouldPay()
    {
        if ($this->agri_id && !Advice::query()
                ->where('agri_id', $this->agri_id)
                ->accepted()
                ->whereDate($this->perDayColumn, $this->getAttribute($this->perDayColumn))
                ->exists())

            return true;

        if ($this->agent_id && !Advice::query()
                ->where('agent_id', $this->agent_id)
                ->accepted()
                ->whereDate($this->perDayColumn, $this->getAttribute($this->perDayColumn))
                ->exists())

            return true;

        return false;
    }

    public function getAuthorName(): string
    {

        $name= "نویسنده مشخص نیست";
        if ($this->agent) $name= "متصدی " .$this->agent->getName();
        if ($this->agricul) $name= "کارشناس ".$this->agricul->Name.' '.$this->agricul->Lname;

        return $name;

    }

    public function GetTitle()
    {
        if ($this->title) return $this->title;

        if ($this->title_id == 0) return $this->other_title;

        else {
            $title_advice = TitleAdvice::query()->find($this->title_id);

            if ($title_advice) return $title_advice->title;

            else return $this->title ?? 'عنوان ثبت نشده!';
        }

    }

    public function scopeAccepted($query)
    {
        return $query->where('is_accept', true);
    }

    public function reject()
    {
        $this->update(['is_refused' => true]);
    }

    public function agricul()
    {
        return $this->belongsTo(Agricul::class, 'agri_id');
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class, 'agent_id');
    }

    public function getNameHole($id)
    {

        if ($hole = Hole::query()->find($id))
            return $hole->Name;
        else
            return $hole = 'ایستگاه مورد نظر یافت نشد';
    }

    public function AdviceLikes()
    {

        return $this->hasMany(AdviceLikes::class, 'advice_id', 'id');
    }

    public function countOwnerLikedThisAdvice($owner_id)
    {

        return $count = AdviceLikes::query()->where('advice_id', $this['id'])->where('owner_id', $owner_id)->count();
    }

    public function getNameAgri($id)
    {
        if ($Agricul = Agricul::query()->find($id)) {

            $Lname = $Agricul->Name;
            $Lname .= ' ';
            $Lname .= $Agricul->Lname;
            return $Lname;

        } else {

            $Lname = 'کارشناس یافت نشد';
            return $Lname;

        }

    }

    public function agriName()
    {

        if ($this->agri_id)

            return Agricul::query()->find($this->agri_id)->getName();

        return 'کارشناس یافت نشد';

    }

    public function isSat($id)
    {
        $Agricul = Agricul::query()->find($id);

        if ($Agricul)
            $sat = $Agricul->IsActiveDrop;
        else
            $sat = 'نا مشخص';
        return $sat;

    }

    public function getNameAgent($id)
    {
        if ($Agent = Agent::query()->find($id))
            return $Agent->Name_Lname;
        else
            return $Agent = 'متصدی یافت نشد';
    }

    public function hole()
    {

        $city = City::query()->where('Ostan', $this->ostan)->where('City', $this->city)->first();
        return Hole::query()->find($this->hole_id) ?? new Hole(['Name' => $city ? $city->getFullName() : '']);
    }

    public function getHole()
    {

        return $this->belongsTo(Hole::class, 'hole_id', 'id');
    }

    public function isEditable()
    {

        return $this->created_at->diffInMinutes(now()) <= 1000 ? 1 : 0;
    }

    public function getCity()
    {
        $city = City::query()->where('Ostan', $this->ostan)->where('City', $this->city)->first();

        $city = $city ? $city->getFullName() : '';

        if ($this->township_id) $city = Township::query()->find($this->township_id)->full_name;

        return "{$city}، " . $this->District;
    }

    public function ownerAccepted()
    {
        $advise = AdviceOwnerAccept::query()
            ->where('owner_id', SessionManager::getOwnerId())
            ->where('advice_id', $this->id)
            ->first();
        return $advise ?? false;
    }

    public function LikeNumber()
    {
        return AdviceOwnerAccept::query()
            ->where('advice_id', $this->id)
            ->where('like', 1)
            ->count();
    }

    public function DislikeNumber()
    {
        return AdviceOwnerAccept::query()
            ->where('advice_id', $this->id)
            ->where('like', 0)
            ->count();
    }

}
