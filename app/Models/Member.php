<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $guarded = [];

    public function receives()
    {
        return $this->hasMany(LoanReceive::class);
    }

    
}
