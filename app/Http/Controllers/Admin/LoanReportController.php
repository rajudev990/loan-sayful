<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Http\Request;

class LoanReportController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:view loan-report')->only('index');
        $this->middleware('permission:create loan-report')->only(['create', 'store']);
        $this->middleware('permission:edit loan-report')->only(['edit', 'update']);
        $this->middleware('permission:delete loan-report')->only('destroy');
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = Member::where('status', 1)->get();
        $groups = Group::where('status',1)->get();
        return view('admin.member.loan.reports.index', compact('members','groups'));
    }

    public function fetchLoanDetails(Request $request)
    {
        $loan = Loan::with([
            'member',
            'loanReceive',
            'withdraws',
            'percentage'
        ])->where('id', $request->member_loan_id)->first();

        if (!$loan) {
            return response()->json(['status' => 'error', 'message' => 'Loan not found.']);
        }

        $loanAmount = (($loan->amount * $loan->percentage->amount) / 100) + $loan->amount;
        $loanPaid = $loan->loanReceive->sum('amount');
        $savings = $loan->loanReceive->sum('savings_amount');
        $withdraws = $loan->withdraws->sum('amount');
        $savingsBalance = $savings - $withdraws;

        $cumulativeSavings = 0;

        $installments = $loan->loanReceive->map(function ($item, $index) use ($loan, $loanAmount, &$cumulativeSavings) {
            $cumulativeSavings += $item->savings_amount;

            return [
                'date' => \Carbon\Carbon::parse($item->date)->format('d-m-Y'),
                'kisti_no' => $index + 1,
                'kisti' => $item->amount,
                'loan_balance' => $loanAmount - $loan->loanReceive->take($index + 1)->sum('amount'),
                'savings' => $item->savings_amount,
                'savings_balance' => $cumulativeSavings,
                'signature' => $item->signature,
            ];
        });

        return response()->json([
            'status' => 'success',
            'member' => [
                'name' => $loan->member->name,
                'phone' => $loan->member->phone,
                'address' => $loan->member->address,
                'number' => $loan->member->serial,
            ],
            'installments' => $installments,
            'savings_summary' => [
                'total_savings' => $savings,
                'total_withdraws' => $withdraws,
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
