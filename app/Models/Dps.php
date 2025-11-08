<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dps extends Model
{
    protected $guarded = [];

    public function member()
    {
        return $this->belongsTo(DpsMember::class, 'member_id');
    }

    public function dpsReceive()
    {
        return $this->hasMany(DpsReceive::class, 'dps_id');
    }

    public function withdraws()
    {
        return $this->hasMany(DpsWithdrawal::class, 'dps_id');
    }

    public function percentage()
    {
        return $this->belongsTo(DpsSetting::class, 'dps_type_id');
    }

    public function dpsClose()
    {
        return $this->hasMany(dpsClose::class,'dps_id');
    }
}
