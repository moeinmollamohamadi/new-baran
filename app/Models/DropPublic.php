<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Kavoshgaran\Session\SessionManager;

class DropPublic extends Model
{
    protected $table = 'droppublics';
    protected $fillable = [
        'DropName',
        'AttackSymptoms',
        'PoisonName',
        'PoisonAmount',
        'nonPoison',
        'TimeAnti',
        'phone',
        'Visiable',
        'District',
        'city',
        'ostan'
    ];

    public function ownerAccepted()
    {

        return DropPublicOwnerAccept::query()->where('owner_id', SessionManager::getOwnerId())->where('drop_id', $this->id)->count();
    }

    public function dropProb()
    {

        $count = $this->ownerAccepts()->count();
        $sum = 5 * $count;

        if ($sum + 50 > 90)
            return 90;
        else
            return $sum + 50;

    }

    public function ownerAccepts()
    {

        return $this->hasMany(DropPublicOwnerAccept::class, 'drop_id', 'id');
    }

    public function AgriculName()
    {
        $agri = Agricul::query()->find($this->agid);
        return $agri ? $agri->Name . ' ' . $agri->Lname : 'خطا!';
    }
}
