<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dps;
use App\Models\DpsClose;
use App\Models\DpsReceive;
use App\Models\DpsWithdrawal;
use App\Models\EmployeSalary;
use App\Models\Expense;
use App\Models\Investment;
use App\Models\Loan;
use App\Models\LoanReceive;
use App\Models\LoanSavingsWithdrawal;
use Illuminate\Http\Request;
use Carbon\Carbon;


class ReportController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:view reports')->only('index');
        $this->middleware('permission:create reports')->only(['create', 'store']);
        $this->middleware('permission:edit reports')->only(['edit', 'update']);
        $this->middleware('permission:delete reports')->only('destroy');
    }

    public function index(Request $request)
    {
        $reportType = $request->report_type ?? null;
        $startDate  = $request->start_date ?? null;
        $endDate    = $request->end_date ?? null;

        $data = collect();
        $total = 0;

        if ($reportType == 'expense') {
            $query = Expense::query();
            if ($startDate) $query->whereDate('date', '>=', $startDate);
            if ($endDate) $query->whereDate('date', '<=', $endDate);
            if ($request->filled('created')) $query->where('created', 'like', '%' . $request->created . '%');
            $data = $query->orderBy('date', 'desc')->get();
            $total = $data->sum('amount');
        } elseif ($reportType == 'salary') {
            $query = EmployeSalary::with('staff');
            if ($startDate) $query->whereDate('date', '>=', $startDate);
            if ($endDate) $query->whereDate('date', '<=', $endDate);
            if ($request->filled('created')) $query->where('created', 'like', '%' . $request->created . '%');
            $data = $query->orderBy('date', 'desc')->get();
            $total = $data->sum('amount');
        } elseif ($reportType == 'loan') {
            $loans = Loan::with(['member', 'loanReceive', 'withdraws']);
            if ($startDate) $loans->whereDate('created_at', '>=', $startDate);
            if ($endDate) $loans->whereDate('created_at', '<=', $endDate);
            $data = $loans->get();

            foreach ($data as $loan) {
                $received = $loan->loanReceive->sum('amount');
                $savings  = $loan->loanReceive->sum('savings_amount');
                $withdraw = $loan->withdraws->sum('amount');
                $percentage = $loan->percentage->amount;
                $payable_amount = $loan->amount + (($loan->amount * $percentage) / 100);

                $loan->received_amount = $received;
                $loan->profit          = $payable_amount - $received;
                $loan->savings   = $savings;
                $loan->withdraw   = $withdraw;
                $loan->saving_profit   = $savings - $withdraw;
                $loan->percentage   = $percentage;
                $loan->payable   = $payable_amount;

                $total += $received;
            }
        } elseif ($reportType == 'dps') {
            $dpses = Dps::with(['member', 'dpsReceive', 'withdraws', 'dpsClose']);
            if ($startDate) $dpses->whereDate('created_at', '>=', $startDate);
            if ($endDate) $dpses->whereDate('created_at', '<=', $endDate);
            $data = $dpses->get();

            $total = 0;
            foreach ($data as $dps) {
                $received = $dps->dpsReceive->sum('amount');
                $savings  = $dps->dpsReceive->sum('savings_amount');
                $withdraw = $dps->withdraws->sum('amount');
                $close    = $dps->dpsClose->sum('amount');
                $balance  = $dps->amount - $received;

                $dps->received_amount = $received;
                $dps->profit          = $balance;      // অবশিষ্ট টাকা
                $dps->savings         = $savings;
                $dps->withdraw        = $withdraw;
                $dps->saving_profit   = $savings - $withdraw;
                $dps->close_amount    = $close;

                $total += $received;
            }
        }


        return view('admin.reports.index', compact('reportType', 'data', 'total', 'startDate', 'endDate'));
    }




    /**
     * Display a listing of the resource.
     */

    // public function index(Request $request)
    // {
    //     $type = $request->input('type', 'all');
    //     $days = $request->input('days');
    //     $startDate = $request->input('start_date');
    //     $endDate   = $request->input('end_date');

    //     // Queries
    //     $loanQuery = Loan::query();
    //     $loanReceiveQuery = LoanReceive::query();
    //     $loanSavingsQuery = LoanReceive::query();
    //     $loanSavingsWithdrawalQuery = LoanSavingsWithdrawal::query();

    //     $dpsQuery = Dps::query();
    //     $dpsReceiveQuery = DpsReceive::query();
    //     $dpsSavingsQuery = DpsReceive::query();
    //     $dpsWithdrawQuery = DpsWithdrawal::query();
    //     $dpsCloseQuery = DpsClose::query();

    //     $investQuery = Investment::query();
    //     $expenseQuery = Expense::query();

    //     // Days filter
    //     if ($days) {
    //         $date = now();
    //         if ($days == '7days') {
    //             $startDate = $date->copy()->subDays(7)->startOfDay();
    //         } elseif ($days == '14days') {
    //             $startDate = $date->copy()->subDays(14)->startOfDay();
    //         } elseif ($days == '30days') {
    //             $startDate = $date->copy()->subDays(30)->startOfDay();
    //         }
    //         $endDate = $date->endOfDay();
    //     }

    //     // Date range filter
    //     if ($startDate && $endDate) {
    //         $loanQuery->whereBetween('created_at', [$startDate, $endDate]);
    //         $loanReceiveQuery->whereBetween('created_at', [$startDate, $endDate]);
    //         $loanSavingsQuery->whereBetween('created_at', [$startDate, $endDate]);
    //         $loanSavingsWithdrawalQuery->whereBetween('created_at', [$startDate, $endDate]);

    //         $dpsQuery->whereBetween('created_at', [$startDate, $endDate]);
    //         $dpsReceiveQuery->whereBetween('created_at', [$startDate, $endDate]);
    //         $dpsSavingsQuery->whereBetween('created_at', [$startDate, $endDate]);
    //         $dpsWithdrawQuery->whereBetween('created_at', [$startDate, $endDate]);
    //         $dpsCloseQuery->whereBetween('created_at', [$startDate, $endDate]);

    //         $investQuery->whereBetween('created_at', [$startDate, $endDate]);
    //         $expenseQuery->whereBetween('created_at', [$startDate, $endDate]);
    //     }

    //     // Loan
    //     $totalLoan = $loanQuery->sum('amount');
    //     $totalReceiveLoan = $loanReceiveQuery->sum('amount');
    //     $totalLoanSavings = $loanSavingsQuery->sum('savings_amount');
    //     $totalLoanWithdrawSavings = $loanSavingsWithdrawalQuery->sum('amount');
    //     $netLoanSavings = $totalLoanSavings - $totalLoanWithdrawSavings;
    //     $netLoanProfit = $totalLoan - ($totalReceiveLoan + $netLoanSavings);

    //     // DPS
    //     $totalDps = $dpsQuery->sum('amount');
    //     $totalReceiveDps = $dpsReceiveQuery->sum('amount');
    //     $totalDpsSavings = $dpsSavingsQuery->sum('savings_amount');
    //     $totalDpsWithdrawSavings = $dpsWithdrawQuery->sum('amount');
    //     $netDpsSavings = $totalDpsSavings - $totalDpsWithdrawSavings;
    //     $netDpsProfit = $totalDps - ($totalReceiveDps + $netDpsSavings);
    //     $dpsClose = $dpsCloseQuery->sum('amount');

    //     // Outside
    //     $totalInvest = $investQuery->sum('amount');
    //     $totalExpense = $expenseQuery->sum('amount');

    //     // Net Profit
    //     $netProfit = ($netLoanProfit + $netDpsProfit + $totalInvest) - $totalExpense;

    //     return view('admin.reports.report', compact(
    //         'totalLoan',
    //         'totalReceiveLoan',
    //         'totalLoanSavings',
    //         'totalLoanWithdrawSavings',
    //         'netLoanProfit',

    //         'totalDps',
    //         'totalReceiveDps',
    //         'totalDpsSavings',
    //         'totalDpsWithdrawSavings',
    //         'netDpsProfit',
    //         'dpsClose',

    //         'totalInvest',
    //         'totalExpense',
    //         'netProfit',
    //         'startDate',
    //         'endDate',
    //         'days',
    //         'type'
    //     ));
    // }




    // public function index(Request $request)
    // {

    //     return view('admin.reports.report');


    //     $startDate = $request->start_date ? Carbon::parse($request->start_date)->startOfDay() : null;
    //     $endDate = $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : null;

    //     if ($request->filter == '7days') {
    //         $startDate = Carbon::now()->subDays(7)->startOfDay();
    //         $endDate = Carbon::now()->endOfDay();
    //     } elseif ($request->filter == '14days') {
    //         $startDate = Carbon::now()->subDays(14)->startOfDay();
    //         $endDate = Carbon::now()->endOfDay();
    //     } elseif ($request->filter == '30days') {
    //         $startDate = Carbon::now()->subDays(30)->startOfDay();
    //         $endDate = Carbon::now()->endOfDay();
    //     }

    //     $between = function ($model) use ($startDate, $endDate) {
    //         return $model->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
    //             $q->whereBetween('created_at', [$startDate, $endDate]);
    //         });
    //     };

    //     $investment = $between(Investment::query())->sum('amount');
    //     $expense = $between(Expense::query())->sum('amount');
    //     $employeeSalary = $between(EmployeSalary::query())->sum('amount');
    //     $loanGiven = $between(Loan::query())->sum('amount');
    //     $loanReceived = $between(LoanReceive::query())->sum('amount');
    //     $loanSavingsReceived = $between(LoanReceive::query())->sum('savings_amount');
    //     $loanSavingsWithdrawal = $between(LoanSavingsWithdrawal::query())->sum('amount');
    //     $dpsInvestment = $between(Dps::query())->sum('amount');
    //     $dpsReceived = $between(DpsReceive::query())->sum('amount');
    //     $dpsSavingsReceived = $between(DpsReceive::query())->sum('savings_amount');
    //     $dpsWithdrawals = $between(DpsWithdrawal::query())->sum('amount');

    //     $totalInvestment = $investment + $loanReceived + $dpsReceived + $loanSavingsReceived + $dpsSavingsReceived;
    //     $totalExpense = $expense + $employeeSalary + $loanGiven + $loanSavingsWithdrawal + $dpsWithdrawals;
    //     $netBalance = $totalInvestment - $totalExpense;

    //     return view('admin.reports.index', compact(
    //         'investment',
    //         'expense',
    //         'employeeSalary',
    //         'loanGiven',
    //         'loanReceived',
    //         'loanSavingsReceived',
    //         'loanSavingsWithdrawal',
    //         'dpsInvestment',
    //         'dpsReceived',
    //         'dpsSavingsReceived',
    //         'dpsWithdrawals',
    //         'totalInvestment',
    //         'totalExpense',
    //         'netBalance',
    //         'startDate',
    //         'endDate'
    //     ));
    // }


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
