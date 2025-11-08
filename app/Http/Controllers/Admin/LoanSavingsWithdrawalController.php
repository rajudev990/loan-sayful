<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Loan;
use App\Models\LoanReceive;
use App\Models\LoanSavingsWithdrawal;
use App\Models\Member;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LoanSavingsWithdrawalController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:view loan-savings')->only('index');
        $this->middleware('permission:create loan-savings')->only(['create', 'store']);
        $this->middleware('permission:edit loan-savings')->only(['edit', 'update']);
        $this->middleware('permission:delete loan-savings')->only('destroy');
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = Member::where('status', 1)->get();
        $groups = Group::where('status',1)->get();
        return view('admin.member.loan.savings.index', compact('members','groups'));
    }

    // YourController.php

    public function getMemberLoan($member_id)
    {
        $loans = Loan::where('member_id', $member_id)->get();
        return response()->json($loans);
    }

    public function getLoanReceives($loanId)
    {
        $receives = LoanReceive::with(['member', 'loan'])
            ->where('loan_id', $loanId)
            ->get();

        // মোট সঞ্চয় (LoanReceive থেকে)
        $totalSavings = $receives->sum('savings_amount');

        // LoanSavingsWithdrawal থেকে এই লোন আইডির সব amount এর যোগফল
        $totalWithdrawals = LoanSavingsWithdrawal::where('loan_id', $loanId)->sum('amount');

        // প্রকৃত মোট সঞ্চয় (সঞ্চয় - উত্তোলন)
        $netSavings = $totalSavings - $totalWithdrawals;

        $totalPaidLoan     = $receives->sum('amount');
        $totalInstallments = $receives->count();

        $loan = Loan::with(['percentage', 'loanLimit'])->find($loanId);

        $loanAmount        = $loan ? floatval($loan->amount) : 0;
        $percentageAmount  = floatval(optional($loan->percentage)->amount ?? 0);
        $installmentLimit  = intval(optional($loan->loanLimit)->limit ?? 0);

        $profit = ($loanAmount * $percentageAmount) / 100;
        $totalLoanWithProfit = $loanAmount + $profit;
        $installmentAmount = $installmentLimit > 0 ? ($totalLoanWithProfit / $installmentLimit) : 0;
        $remainingBalance = $totalLoanWithProfit - $totalPaidLoan;

        return response()->json([
            'receives'              => $receives,
            'percentage'            => $percentageAmount,
            'total_saving'          => number_format($netSavings, 2), // এখানে প্রকৃত সঞ্চয় পাঠানো হচ্ছে
            'total_paid_loan'       => number_format($totalPaidLoan, 2),
            'total_installments'    => $totalInstallments,
            'total_loan_amount'     => number_format($loanAmount, 2),
            'profit'                => number_format($profit, 2),
            'total_with_percentage' => number_format($totalLoanWithProfit, 2),
            'installment_amount'    => number_format($installmentAmount, 2),
            'installment_limit'     => $installmentLimit,
            'remaining_amount'      => number_format($remainingBalance, 2),
        ]);
    }



    public function getMemberLoans($memberId)
    {
        $loans = Loan::where('member_id', $memberId)->get();

        return response()->json($loans);
    }

    public function getLoanSummary($loanId)
    {
        $receives = LoanReceive::where('loan_id', $loanId)->get();
        $totalSavings = $receives->sum('savings_amount');
        $totalPaidLoan = $receives->sum('amount');
        $totalInstallments = $receives->count();

        $loan = Loan::with(['percentage', 'loanLimit'])->find($loanId);
        $loanAmount = $loan ? floatval($loan->amount) : 0;
        $percentageAmount = floatval(optional($loan->percentage)->amount ?? 0);
        $installmentLimit = intval(optional($loan->loanLimit)->limit ?? 0);

        $profit = ($loanAmount * $percentageAmount) / 100;
        $totalLoanWithProfit = $loanAmount + $profit;
        $installmentAmount = $installmentLimit > 0 ? ($totalLoanWithProfit / $installmentLimit) : 0;
        $remainingBalance = $totalLoanWithProfit - $totalPaidLoan;

        // 🟡 Get total withdrawn from LoanSavingsWithdrawal
        $totalWithdrawn = LoanSavingsWithdrawal::where('loan_id', $loanId)->sum('amount');
        $availableSavings = $totalSavings - $totalWithdrawn;

        return response()->json([
            'loan' => number_format($loanAmount, 2),
            'savings' => number_format($totalSavings, 2),
            'available_savings' => number_format($availableSavings, 2), // 🟢 send to frontend
            'total_result' => number_format($totalLoanWithProfit, 2),
            'installment_amount' => number_format($installmentAmount, 2),
            'remaining_amount' => number_format($remainingBalance, 2),
            'percentage' => $percentageAmount . '%',
            'profit' => number_format($profit, 2),
            'total_installments' => $totalInstallments,
            'installment_limit' => $installmentLimit,
            'total_paid_loan' => number_format($totalPaidLoan, 2),
        ]);
    }






    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $members = Member::where('status', 1)->get();
        $groups = Group::where('status',1)->get();
        return view('admin.member.loan.savings.create', compact('members','groups'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Step 1: Validation
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'member_loan' => 'required|exists:loans,id',
            'date' => 'required|date',
            'amount' => 'required|numeric|min:0',
            'total_savings' => 'required|numeric|min:0',
        ], [
            'member_id.required' => 'সদস্য নির্বাচন করা আবশ্যক।',
            'member_id.exists' => 'সদস্য বৈধ নয়।',
            'member_loan.required' => 'লোন নির্বাচন করা আবশ্যক।',
            'member_loan.exists' => 'লোন বৈধ নয়।',
            'date.required' => 'তারিখ নির্বাচন করা আবশ্যক।',
            'amount.required' => 'উত্তোলনকৃত পরিমাণ লিখুন।',
            'amount.numeric' => 'উত্তোলনকৃত পরিমাণ সংখ্যা হতে হবে।',
            'total_savings.required' => 'মোট সঞ্চয় লিখুন।',
            'total_savings.numeric' => 'মোট সঞ্চয় সংখ্যা হতে হবে।',
        ]);

        // Step 2: Check if amount <= total_savings
        if ($request->amount > $request->total_savings) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['amount' => 'উত্তোলনের পরিমাণ মোট সঞ্চয়ের থেকে বেশি হতে পারবে না।']);
        }

        // Step 3: Calculate actual savings balance from database
        $totalSavingsFromDB = LoanReceive::where('member_id', $request->member_id)
            ->where('loan_id', $request->member_loan)
            ->sum('savings_amount');

        $totalWithdrawn = LoanSavingsWithdrawal::where('member_id', $request->member_id)
            ->where('loan_id', $request->member_loan)
            ->sum('amount');

        $remainingBalance = $totalSavingsFromDB - $totalWithdrawn;

        // Step 4: Check if anything is left to withdraw
        if ($remainingBalance <= 0) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['amount' => 'এই সদস্যের জন্য আর কোনো উত্তোলনযোগ্য সঞ্চয় অবশিষ্ট নেই।']);
        }

        // Step 5: Requested amount must not exceed remaining balance
        if ($request->amount > $remainingBalance) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['amount' => 'এই লোনের জন্য সর্বোচ্চ উত্তোলনযোগ্য: ' . $remainingBalance . ' টাকা।']);
        }

        // Step 6: Store withdrawal
        $withdrawal = new LoanSavingsWithdrawal();
        $withdrawal->member_id = $request->member_id;
        $withdrawal->loan_id = $request->member_loan;
        $withdrawal->date = $request->date;
        $withdrawal->amount = $request->amount;
        $withdrawal->status = 1;
        $withdrawal->signature = auth()->guard('admin')->user()->name ?? null;
        $withdrawal->save();

        return redirect()->route('admin.loan-savings-withdrawal.index')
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

    public function downloadPdf($loanId)
    {
        $receives = LoanReceive::with('member', 'loan')
            ->where('loan_id', $loanId)
            ->get();

        $loan = Loan::findOrFail($loanId);

        // আপনি এখানে আপনার গণনা যেমন লাভ, কিস্তি ইত্যাদি করবেন (উদাহরণ নিচে)
        $totalLoanAmount = $loan->amount;
        $percentage = $loan->percentage->value;
        $profit = ($totalLoanAmount * $percentage) / 100;
        $totalWithPercentage = $totalLoanAmount + $profit;
        $totalPaidLoan = $receives->sum('amount');
        $totalSaving = $receives->sum('savings_amount');
        $remainingAmount = $totalWithPercentage - $totalPaidLoan;

        $data = [
            'receives' => $receives,
            'loan' => $loan,
            'totalLoanAmount' => number_format($totalLoanAmount, 2),
            'percentage' => number_format($percentage, 2),
            'profit' => number_format($profit, 2),
            'totalWithPercentage' => number_format($totalWithPercentage, 2),
            'totalPaidLoan' => number_format($totalPaidLoan, 2),
            'totalSaving' => number_format($totalSaving, 2),
            'remainingAmount' => number_format($remainingAmount, 2),
        ];

        $pdf = Pdf::loadView('admin.member.loan.savings.withdrawal-pdf', $data);

        // বাংলা ফন্ট ব্যবহার করার জন্য config বা custom font যুক্ত করতে হবে
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('loan-receive-details.pdf');
    }
}
