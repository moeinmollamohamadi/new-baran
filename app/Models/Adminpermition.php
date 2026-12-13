<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use function auth;

class Adminpermition extends Model
{
    public $incrementing = false;
    protected $guarded = ['role_id'];

    public static function access($table, $action, $role_id = null)
    {

        if (is_null($role_id)) $role_id = auth()->user()->admin->role_id;

        if ($role_id == 0 || $role_id == '' || $role_id == null) {
            return false;
        }

        $c = Adminpermition::query()->where([
            ['role_id', $role_id],
            ['table', $table],
            ['action', $action],
            ['have', 1]
        ])->count();
        if (is_null($c) || $c <= 0) {

            return false;
        } else {
            return true;
        }
        return false;
    }
}
