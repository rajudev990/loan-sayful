<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DpsMember extends Model
{
    protected $guarded = [];

    public function dps()
    {
        return $this->hasMany(Dps::class, 'member_id');
    }
}
