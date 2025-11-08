<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dps;
use App\Models\DpsReceive;
use App\Models\Loan;
use App\Models\LoanReceive;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AutoProcessController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:view auto-loan')->only('index');
        $this->middleware('permission:create auto-loan')->only(['create', 'store']);
        $this->middleware('permission:edit auto-loan')->only(['edit', 'update']);
        $this->middleware('permission:delete auto-loan')->only('destroy');
    }


    public function loan()
    {
        $today = strtolower(now()->format('l'));

        $todayDate = now()->toDateString();

        // আজকের দিন যেসব লোনে কিস্তি নেওয়া হয়ে গেছে
        $alreadyReceivedLoanIds = LoanReceive::whereDate('date', $todayDate)->pluck('loan_id')->toArray();



        $loans = Loan::with([
            'group',
            'member',
            'loanLimit',
            'percentage',
            'loanReceive',          // related payments
            'withdraws' // savings withdrawals
        ])
            ->whereRaw("FIND_IN_SET(?, LOWER(loan_day))", [$today])
            ->whereNotIn('id', $alreadyReceivedLoanIds) // ✅ এই লাইনে filtering হচ্ছে
            ->get();

        return view('admin.process.loan', compact('loans', 'today'));
    }
    public function storeFromAutoLoan(Request $request)
    {
        $validated = $request->validate([
            'loan_id'         => 'required|exists:loans,id',
            'member_id'       => 'required|exists:members,id',
            'signature'        => 'nullable|',
            'amount'          => 'required|numeric|min:1',
            'savings_amount'  => 'nullable|numeric|min:0',
            'date'            => 'required|date',
        ]);

        LoanReceive::create([
            'loan_id'        => $request->loan_id,
            'member_id'      => $request->member_id,
            'signature'       => $request->signature,
            'amount'         => $request->amount,
            'savings_amount' => $request->savings_amount ?? 0,
            'date'           => $request->date,
        ]);

        return back()->with('success', 'কিস্তি সফলভাবে যুক্ত হয়েছে');
    }


    public function dps()
    {
        $today = strtolower(now()->format('l'));
        $todayDate = now()->toDateString();
        $todayDay = now()->format('d'); // আজকের দিন (e.g., 22)

        // আজকের তারিখে যেসব Dps receive হয়েছে
        $alreadyReceivedDpsIds = DpsReceive::whereDate('date', $todayDate)->pluck('dps_id')->toArray();

        // dps_date এর 'day' অংশ যদি আজকের দিনের সমান হয়
        $dps = Dps::with([
            'member',
            'percentage',
            'dpsReceive',
            'withdraws'
        ])
            ->whereRaw("DAY(dps_date) = ?", [$todayDay]) // ✅ main filter
            ->whereNotIn('id', $alreadyReceivedDpsIds)
            ->get();

        return view('admin.process.dps', compact('dps', 'today'));
    }

    public function storeFromAutoDps(Request $request)
    {
       
        $validated = $request->validate([
            'dps_id'         => 'required|exists:dps,id',
            'member_id'      => 'required|',
            'amount'         => 'required|numeric|min:1',
            'savings_amount' => 'nullable|numeric|min:0',
            'date'           => 'required|date',
            'signature'      => 'nullable|string',
        ]);


        DpsReceive::create([
            'dps_id'         => $request->dps_id,
            'member_id'      => $request->member_id,
            'amount'         => $request->amount,
            'savings_amount' => $request->savings_amount ?? 0,
            'date'           => $request->date,
            'signature'      => $request->signature ?? null,
        ]);

        return back()->with('success', 'ডিপিএস কিস্তি সফলভাবে সংরক্ষণ হয়েছে।');
    }
}
