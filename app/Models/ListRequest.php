<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListRequest extends Model
{
    protected $table = 'listrequests';

    protected $guarded = ['id'];

    public function owrequest()
    {
        return $this->belongsTo(OwRequest::class, 'reqtypeid', 'id');
    }

    public function hole()
    {
        return $this->belongsTo(Hole::class, 'hid');
    }

    public function piece()
    {
        return $this->belongsTo(Piece::class);
    }

    public function owner()
    {
        return $this->belongsTo(Owner::class, 'owid');
    }

    public function agricul()
    {
        return $this->belongsTo(Agricul::class, 'agri_id');
    }


    public function get_name_owner($owid)

    {
        $owner = Owner::query()->find($owid);
        if (empty($owner)) return 'بدون کشاورز';
        return $owner['Name'] . ' ' . $owner['Lname'];
    }

    public function get_name_home($hid)
    {
        $hole = Hole::query()->find($hid);

        if ($hole)
            return $hole->Name;
        else
            return "یافت نشد";
    }

    public function getHoleName($removedArg = null)
    {
        $hole = Hole::query()->find($this['hid']);

        return $hole ? $hole->Name : 'ایستگاه یافت نشد!';
    }

    public function getTitle()
    {

        $req = OwRequest::query()->find($this->reqtypeid);
        if ($req)
            return $req->title;
        else
            return 'یافت نشد';
    }

    public function getOwnerName()
    {

        $owner = Owner::query()->find($this->owid);
        return $owner->Name . ' ' . $owner->Lname;
    }

    public function getAgri()
    {
        $agid = $this['agri_id'];

        if ($agid) {
            return Agricul::query()->find($agid)?->getName() ?? "کارشناس کاوشگران";
        }

        return "کارشناس کاوشگران";
    }
}
