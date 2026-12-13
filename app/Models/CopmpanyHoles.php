<?php

namespace App\Models;

use App\Events\CompanyAPI\APIHoleAccepted;
use Illuminate\Database\Eloquent\Model;


class CopmpanyHoles extends Model
{
    protected $table = "company_holes";

    protected $guarded = ['id'];

    public function accept()
    {
        $this->update(['is_active' => 1]);

        event(new APIHoleAccepted($this->company_id, $this->hole_id));
    }

    public function hole()
    {
        return $this->belongsTo(Hole::class);
    }
}
