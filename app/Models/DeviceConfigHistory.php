<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DeviceConfigHistory extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;
    protected $table = 'device_config_history';
    protected $guarded = ['id'];
    protected $casts = [
        'created_at' => 'datetime'
    ];

    public function scopePIRConfig($query)
    {
        return $query->where('config', 'like', 'pir:%');
    }

    public function scopeTimeConfig($query)
    {
        return $query->where('config', 'like', 'T&d:%');
    }

    public function scopeSahrayiConfig($query)
    {
        return $query->where('config', 'like', 'nds:%');
    }

    public function scopeHoleNameConfig($query)
    {
        return $query->where('config', 'like', 'nch:%');
    }

    public function scopeGiahNameConfig($query)
    {
        return $query->where('config', 'like', 'nng:%');
    }

    public function scopePIRTimeConfig($query)
    {
        return $query->where('config', 'like', 'scr:%');
    }

    public function scopeXYConfig($query)
    {
        return $query->where('config', 'like', 'x-y:%');
    }

    public function scopeWindMaxConfig($query)
    {
        return $query->where('config', 'like', 'wsa:%');
    }

    public function scopeTempMaxConfig($query)
    {
        return $query->where('config', 'like', 'sht:%');
    }

    public function scopeSimChargeMinConfig($query)
    {
        return $query->where('config', 'like', 'cra:%');
    }

    public function getConfigParts()
    {
        $cfg = $this->config;
        $rval = null;

        if (!Str::of($this->config)->contains(':')) return null;

        [$cfg, $rval] = Str::of($this->config)->explode(':', 2);

        $val = $rval;

        switch ($cfg) {

            case 'pir' :
                $val = boolval($val);
                break;
            case 'T&d' :
                $val = Carbon::createFromFormat('H:i:s-y/m/d', $val);
                break;
            case 'scr' :
                $val = Str::of($val)->explode('_', 2)->map(fn($item) => "$item:00:00");
                break;
            case 'x-y' :
                $val = Str::of($val)->explode('-', 2)->map(fn($item) => (float)$item);
                break;
            case 'cra' :
            case 'sht' :
            case 'wsa' :
            case 'nds' :
                $val = intval($val);
                break;
            case 'nch':
            case 'nng':
                $val = strval($val);
                break;
        }

        return [
            'raw' => $this->config,
            'cfg' => $cfg,
            'val' => $val,
            'raw_val' => $rval,
            'datetime' => $this->created_at,
        ];
    }
}
