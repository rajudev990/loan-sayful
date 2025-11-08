<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dps;
use App\Models\DpsMember;
use App\Models\DpsReceive;
use App\Models\DpsWithdrawal;
use Illuminate\Http\Request;

class DpsWithdrawlController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:view dps-withdrawal')->only('index');
        $this->middleware('permission:create dps-withdrawal')->only(['create', 'store']);
        $this->middleware('permission:edit dps-withdrawal')->only(['edit', 'update']);
        $this->middleware('permission:delete dps-withdrawal')->only('destroy');
    }



    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = DpsMember::where('status', 1)->get();
        return view('admin.dpsmember.dps.savings.index', compact('members'));
    }

    // AJAX: সদস্য অনুযায়ী ডিপিএস লোড
    public function getMemberDps($memberId)
    {
        $dps = Dps::where('member_id', $memberId)->select('id', 'serial')->get();
        return response()->json($dps);
    }

    public function getDpsReceives($dpsId)
    {
        $dps = Dps::with('percentage')->findOrFail($dpsId);

        $receives = DpsReceive::with('member', 'dps')
            ->where('dps_id', $dpsId)
            ->orderBy('date')
            ->get();

        $withdrawals = DpsWithdrawal::where('dps_id', $dpsId)->get();

        $profit = ($dps->amount * $dps->percentage->percentage) / 100;
        $totalPayable = $dps->amount + $profit;
        $installmentAmount = $totalPayable / $dps->percentage->type * 12;

        $totalReceived = $receives->sum('amount');
        $totalSavings = $receives->sum('savings_amount');
        $totalWithdrawn = $withdrawals->sum('amount');
        $availableBalance = $totalSavings - $totalWithdrawn;
        $perkisty = $dps->amount / ($dps->percentage->type * 12);

        $balance = $dps->amount - $totalReceived;

        $response = [
            'receives'              => $receives,
            'total_dps_amount'      => number_format($dps->amount, 2),
            'percentage'            => $dps->percentage->percentage,
            'profit'                => number_format($profit, 2),
            'perkisty'                => number_format($perkisty, 2),
            'installment_limit'     => $dps->percentage->type * 12,
            'installment_amount'    => number_format($installmentAmount, 2),
            'total_with_percentage' => number_format($totalPayable, 2),
            'total_paid_dps'        => number_format($totalReceived, 2),
            'total_saving'          => number_format($totalSavings, 2),
            'total_withdrawn'       => number_format($totalWithdrawn, 2),
            'remaining_amount'      => number_format($totalPayable - $totalReceived, 2),
            'available_balance'     => number_format($availableBalance, 2),
            'balance'     => number_format($balance, 2),
        ];

        return response()->json($response);
    }


    public function getDPSSummary($dpsId)
    {
        $dps = Dps::with('percentage')->findOrFail($dpsId);

        $receives = DpsReceive::where('dps_id', $dpsId)->get();
        $totalSavings = $receives->sum('savings_amount');
        $totalPaid = $receives->sum('amount');
        $totalInstallments = $receives->count();

        // ✅ লাভের হার ও কিস্তি সংখ্যা হিসাব
        $percentage = floatval($dps->percentage->percentage ?? 0); // লাভের হার (%)
        $installmentLimit = intval($dps->percentage->type ?? 0) * 12; // বছর × ১২ মাস

        $dpsAmount = floatval($dps->amount);
        $profit = ($dpsAmount * $percentage) / 100;
        $totalWithProfit = $dpsAmount + $profit;

        $installmentAmount = $installmentLimit > 0 ? ($dpsAmount / $installmentLimit) : 0;
        $remainingAmount = $totalWithProfit - $totalPaid;

        // ✅ সঞ্চয় উত্তোলনের হিসাব
        $totalWithdrawn = DpsWithdrawal::where('dps_id', $dpsId)->sum('amount');
        $availableBalance = $totalSavings - $totalWithdrawn;

        $balance = $dps->amount - $totalPaid;

        return response()->json([
            'total_dps_amount'       => number_format($dpsAmount, 2),
            'percentage'             => number_format($percentage, 2),
            'profit'                 => number_format($profit, 2),
            'installment_limit'      => $installmentLimit,
            'perkisty'               => number_format($installmentAmount, 2),
            'total_saving'           => number_format($totalSavings, 2),
            'total_withdrawn'        => number_format($totalWithdrawn, 2),
            'available_balance'      => $availableBalance,
            'balance'      => $balance,
        ]);
    }







    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $members = DpsMember::where('status', 1)->get();
        return view('admin.dpsmember.dps.savings.create', compact('members'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // ✅ Step 1: Validation
        $request->validate([
            'member_id'      => 'required|',
            'member_loan'    => 'required|',
            'date'           => 'required|date',
            'amount'         => 'required|numeric|min:0',
            'total_savings'  => 'required|numeric|min:0',
        ], [
            'member_id.required'     => 'সদস্য নির্বাচন করা আবশ্যক।',
            'member_id.exists'       => 'সদস্য বৈধ নয়।',
            'member_loan.required'   => 'ডিপিএস নির্বাচন করা আবশ্যক।',
            'member_loan.exists'     => 'ডিপিএস বৈধ নয়।',
            'date.required'          => 'তারিখ নির্বাচন করা আবশ্যক।',
            'amount.required'        => 'উত্তোলনকৃত পরিমাণ লিখুন।',
            'amount.numeric'         => 'উত্তোলনকৃত পরিমাণ সংখ্যা হতে হবে।',
            'total_savings.required' => 'মোট সঞ্চয় লিখুন।',
            'total_savings.numeric'  => 'মোট সঞ্চয় সংখ্যা হতে হবে।',
        ]);

        // ✅ Step 2: Basic Check
        if ($request->amount > $request->total_savings) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['amount' => 'উত্তোলনের পরিমাণ মোট সঞ্চয়ের থেকে বেশি হতে পারবে না।']);
        }

        // ✅ Step 3: Actual Savings Calculation from DB
        $totalSavingsFromDB = DpsReceive::where('member_id', $request->member_id)
            ->where('dps_id', $request->member_loan)
            ->sum('savings_amount');

        $totalWithdrawn = DpsWithdrawal::where('member_id', $request->member_id)
            ->where('dps_id', $request->member_loan)
            ->sum('amount');

        $remainingBalance = $totalSavingsFromDB - $totalWithdrawn;

        // ✅ Step 4: Check if balance is zero
        if ($remainingBalance <= 0) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['amount' => 'এই সদস্যের জন্য আর কোনো উত্তোলনযোগ্য সঞ্চয় অবশিষ্ট নেই।']);
        }

        // ✅ Step 5: Amount must not exceed available balance
        if ($request->amount > $remainingBalance) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['amount' => 'এই ডিপিএসের জন্য সর্বোচ্চ উত্তোলনযোগ্য: ' . number_format($remainingBalance, 2) . ' টাকা।']);
        }

        // ✅ Step 6: Store the withdrawal
        $withdrawal = new DpsWithdrawal();
        $withdrawal->member_id = $request->member_id;
        $withdrawal->dps_id = $request->member_loan;
        $withdrawal->date = $request->date;
        $withdrawal->amount = $request->amount;
        $withdrawal->status = 1;
        $withdrawal->signature = auth()->guard('admin')->user()->name ?? null;
        $withdrawal->save();

        return redirect()->route('admin.dps-withdrawal.index')
            ->with('success', 'উত্তোলন সফলভাবে সংরক্ষণ করা হয়েছে।');
    }







    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
