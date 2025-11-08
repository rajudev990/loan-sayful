<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $guarded = [];

    public function member()
    {
        return $this->belongsTo(Member::class,'member_id');
    }

    public function group()
    {
        return $this->belongsTo(Group::class,'group_id');
    }


    public function percentage()
    {
        return $this->belongsTo(InstallmentPercentage::class,'percentage_id');
    }

    public function loanLimit()
    {
        return $this->belongsTo(LoanLimit::class, 'loan_limit_id');
    }

    public function loanReceive()
    {
        return $this->hasMany(LoanReceive::class, 'loan_id');
    }

    public function withdraws()
    {
        return $this->hasMany(LoanSavingsWithdrawal::class,'loan_id');
    }

    



}
