<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DpsReceive extends Model
{
    protected $guarded = [];

    public function member()
    {
        return $this->belongsTo(DpsMember::class, 'member_id');
    }

    public function dps()
    {
        return $this->belongsTo(Dps::class, 'dps_id');
    }
}
