<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notes extends Model
{
    public $timestamps = false;
    protected $table = 'notes';
    protected $guarded = [];

    public function agricul()
    {
        return $this->belongsTo(Agricul::class, 'agri_id');
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class, 'agent_id');
    }
    public function owner()
    {
        return $this->belongsTo(Owner::class, 'owner_id');
    }
    public function agriName()
    {

        $agricul=Agricul::query()->find($this->agri_id);

        if ($agricul)

            return $agricul->getName();
        else

        return ' یافت نشد';

    }
    public function getNameAgent()
    {
        if ($Agent = Agent::query()->find($this->agent_id))
            return $Agent->Name;
        else
            return  'متصدی یافت نشد';
    }

    public function getNameOwner()
    {
        $owner=Owner::query()->find($this->owner_id);

        if ($owner)

            return $owner->getFullNameAttribute();
        else
        return ' یافت نشد';
    }
    public function apiCompany()
    {
        return $this->belongsTo(\App\Models\CopmpanyApi::class, 'api_company_id');
    }



}
