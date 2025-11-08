<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dps;
use App\Models\DpsMember;
use App\Models\DpsWithdrawal;
use Illuminate\Http\Request;

class DpsReportController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:view dps-reports')->only('index');
        $this->middleware('permission:create dps-reports')->only(['create', 'store']);
        $this->middleware('permission:edit dps-reports')->only(['edit', 'update']);
        $this->middleware('permission:delete dps-reports')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = DpsMember::where('status', 1)->get();
        return view('admin.dpsmember.dps.reports.index', compact('members'));
    }


    public function getMemberDps($memberId)
    {
        return Dps::where('member_id', $memberId)->get();
    }

    public function fetchDpsDetails(Request $request)
    {
        $request->validate([
            'dps_id' => 'required|exists:dps,id',
        ]);

        $dps = Dps::with(['member', 'dpsReceive', 'withdraws', 'percentage'])->find($request->dps_id);

        if (!$dps) {
            return response()->json(['status' => 'error', 'message' => 'DPS not found.']);
        }

        $percentage = $dps->percentage->percentage ?? 0;
        // $totalPayable = (($dps->amount * $percentage) / 100) + $dps->amount;
        $totalPayable = $dps->amount;

        $totalPaid = $dps->dpsReceive->sum('amount');
        $totalSavings = $dps->dpsReceive->sum('savings_amount');
        $totalWithdraws = $dps->withdraws->sum('amount');
        $savingsBalance = $totalSavings - $totalWithdraws;

        $cumulativeSavings = 0;

        $installments = $dps->dpsReceive->map(function ($item, $index) use ($dps, $totalPayable, &$cumulativeSavings) {
            $cumulativeSavings += $item->savings_amount;
            return [
                'date' => \Carbon\Carbon::parse($item->date)->format('d-m-Y'),
                'kisti_no' => $index + 1,
                'kisti' => $item->amount,
                'loan_balance' => $totalPayable - $dps->dpsReceive->take($index + 1)->sum('amount'),
                'savings' => $item->savings_amount,
                'savings_balance' => $cumulativeSavings,
                'signature' => $item->signature,
            ];
        });

        return response()->json([
            'status' => 'success',
            'member' => [
                'name' => $dps->member->name,
                'phone' => $dps->member->phone,
                'address' => $dps->member->address,
                'number' => $dps->member->serial,
            ],
            'installments' => $installments,
            'savings_summary' => [
                'total_savings' => $totalSavings,
                'total_withdraws' => $totalWithdraws,
                'savings_balance' => $savingsBalance,
            ],
        ]);
    }





    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
