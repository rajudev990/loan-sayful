<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanReceive extends Model
{
    protected $guarded = [];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
    
}
