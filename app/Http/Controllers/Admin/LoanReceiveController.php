<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Loan;
use App\Models\LoanReceive;
use App\Models\LoanSavingsWithdrawal;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LoanReceiveController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view loan-receive')->only('index');
        $this->middleware('permission:create loan-receive')->only(['create', 'store']);
        $this->middleware('permission:edit loan-receive')->only(['edit', 'update']);
        $this->middleware('permission:delete loan-receive')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = LoanReceive::with('member')->get(); // Eager loading for efficiency
        return view('admin.member.loan.receive.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $members = Member::where('status', 1)->get();
        $groups = Group::where('status', 1)->get();
        return view('admin.member.loan.receive.create', compact('members', 'groups'));
    }


    // public function getMemberLoans($memberId)
    // {
    //     $loans = Loan::where('member_id', $memberId)
    //         ->select('id', 'member_loan')
    //         ->get();

    //     return response()->json($loans);
    // }

    // public function getLoanDetails($id)
    // {
    //     $loan = Loan::findOrFail($id);

    //     if (!$loan) {
    //         return response()->json(['message' => 'No loan found'], 404);
    //     }

    //     $loanLimit = $loan->loanLimit;
    //     $percentage = $loan->percentage;

    //     $received = $loan->loanReceive()->sum('amount');
    //     $savings = $loan->loanReceive()->sum('savings_amount');
    //     $withdrawn = LoanSavingsWithdrawal::where('loan_id', $loan->id)->sum('amount'); // 🟠 মোট উত্তোলন
    //     $availableSavings = $savings - $withdrawn;
    //     $availableSavings = $availableSavings > 0 ? $availableSavings : 0; // নেগেটিভ হলে 0 দেখাবে

    //     $loanAmount = floatval($loan->amount);
    //     $percentageAmount = floatval(optional($percentage)->amount ?? 0);
    //     $installmentLimit = intval(optional($loanLimit)->limit ?? 0);

    //     $profit = ($loanAmount * $percentageAmount) / 100;
    //     $total = $loanAmount + $profit;
    //     $installment = $installmentLimit > 0 ? ($total / $installmentLimit) : 0;
    //     $balance = $total - $received;

    //     return response()->json([
    //         'loan_amount'        => $loanAmount,
    //         'percentage'         => $percentageAmount,
    //         'profit'             => round($profit, 2),
    //         'total'              => round($total, 2),
    //         'installment'        => round($installment, 2),
    //         'installment_limit'  => $installmentLimit,
    //         'received_amount'    => round($received, 2),
    //         'savings_amount'     => round($savings, 2),
    //         'available_savings'  => round($availableSavings, 2), // ✅ অবশিষ্ট সঞ্চয়
    //         'balance'            => round($balance, 2),
    //     ]);
    // }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'serial'          => 'required|numeric|unique:loan_receives,serial',
            'member_id'       => 'required|exists:members,id',
            'member_loan'     => 'required|exists:loans,id',
            'amount'          => 'required|numeric|min:0',
            'savings_amount'  => 'required|numeric|min:0',
            'date'            => 'required|date',
            'status'          => 'required|in:0,1',
            'signature'       => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $loan = Loan::findOrFail($request->member_loan);

        // Total amount validation
        $totalReceived = LoanReceive::where('loan_id', $loan->id)->sum('amount');
        $profit = ($loan->amount * $loan->percentage->amount) / 100;
        $total = $loan->amount + $profit;

        if ($totalReceived >= $total) {
            return redirect()->back()->with('error', 'ঋণের সম্পূর্ণ পরিমাণ ইতোমধ্যে গ্রহণ করা হয়েছে।')->withInput();
        }

        // Weekly validation based on input date (Saturday - Friday)
        $date = \Carbon\Carbon::parse($request->date);
        $startOfWeek = (clone $date)->startOfWeek(\Carbon\Carbon::SATURDAY);
        $endOfWeek = (clone $date)->endOfWeek(\Carbon\Carbon::FRIDAY);

        $alreadyReceivedThisWeek = LoanReceive::where('loan_id', $loan->id)
            ->whereBetween('date', [$startOfWeek, $endOfWeek])
            ->exists();

        if ($alreadyReceivedThisWeek) {
            return redirect()->back()->with('error', 'এই সপ্তাহে ইতোমধ্যেই ঋণ গ্রহণ করা হয়েছে।')->withInput();
        }

        // Save
        LoanReceive::create([
            'serial'         => $request->serial,
            'member_id'      => $request->member_id,
            'loan_id'        => $loan->id,
            'amount'         => $request->amount,
            'savings_amount' => $request->savings_amount,
            'date'           => $request->date,
            'status'         => $request->status,
            'signature'      => $request->signature,
            'group_id'      => $request->group_id,
        ]);

        return redirect()->route('admin.loan-receive.index')->with('success', 'ঋণ গ্রহণ সফলভাবে যুক্ত হয়েছে।');
    }




    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = LoanReceive::findOrFail($id);
        $members = Member::where('status', 1)->get();
        $loans = Loan::where('status', 1)
            ->where('member_id', $data->member_id)
            ->get();
        return view('admin.member.loan.receive.edit', compact('data', 'members', 'loans'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = LoanReceive::findOrFail($id);
        $members = Member::where('status', 1)->get();
        $loans = Loan::where('status', 1)
            ->where('member_id', $data->member_id)
            ->get();
        $groups = Group::where('status', 1)->get();
        return view('admin.member.loan.receive.edit', compact('data', 'members', 'loans','groups'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'serial'          => 'required|numeric|unique:loan_receives,serial,' . $id,
            'member_id'       => 'required|exists:members,id',
            'member_loan'     => 'required|exists:loans,id',
            'amount'          => 'required|numeric|min:0',
            'savings_amount'  => 'required|numeric|min:0',
            'date'            => 'required|date',
            'status'          => 'required|in:0,1',
            'signature'       => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $loanReceive = LoanReceive::findOrFail($id);

        $loanReceive->update([
            'serial'         => $request->serial,
            'member_id'      => $request->member_id,
            'loan_id' => $request->member_loan,
            'amount'         => $request->amount,
            'savings_amount' => $request->savings_amount,
            'date'           => $request->date,
            'status'         => $request->status,
            'signature'      => $request->signature,
            'group_id'      => $request->group_id,
        ]);

        return redirect()->route('admin.loan-receive.index')->with('success', 'ঋণ গ্রহণের তথ্য সফলভাবে হালনাগাদ হয়েছে!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Loan::findOrFail($id);

        $data->delete();
        return redirect()->back()->with('success', 'তথ্য সফলভাবে মুছে ফেলা হয়েছে।');
    }
    public function updateStatus(Request $request)
    {
        $item = Loan::findOrFail($request->id);
        $item->status = $request->status;
        $item->save();

        // Check if the request is an AJAX request
        if ($request->ajax()) {
            return response()->json([
                'status' => $item->status,
                'message' => $item->status == 1
                    ? 'স্ট্যাটাস সফলভাবে অ্যাকটিভ করা হয়েছে।'
                    : 'স্ট্যাটাস সফলভাবে ডিঅ্যাকটিভ করা হয়েছে।'
            ]);
        }

        // In case it's not an AJAX request, redirect with a success message
        return back()->with('success', 'স্ট্যাটাস সফলভাবে আপডেট করা হয়েছে।');
    }

    // গ্রুপ অনুযায়ী সদস্য আনবে
    public function getLoanMembers($groupId)
    {
        $members = Loan::where('group_id', $groupId)
            ->with('member') // assuming relation 'member' exists
            ->get()
            ->map(function ($loan) {
                return [
                    'member_id' => $loan->member_id,
                    'member_name' => optional($loan->member)->name
                ];
            })->unique('member_id')->values();

        return response()->json($members);
    }

    public function getMemberLoans($memberId)
    {
        $loans = Loan::where('member_id', $memberId)
            ->get(['id', 'serial']);

        return response()->json($loans);
    }

    // public function getLoanDetails($loanId)
    // {
    //     // এখানে আপনার loan details logic থাকবে
    //     $loan = Loan::findOrFail($loanId);

    //     // Dummy data — আপনি এখানে আপনার logic যোগ করবেন
    //     return response()->json([
    //         'loan_amount' => $loan->amount,
    //         'percentage' => 10,
    //         'profit' => 5000,
    //         'total' => $loan->amount + 5000,
    //         'installment_limit' => 10,
    //         'installment' => ($loan->amount + 5000) / 10,
    //         'received_amount' => 20000,
    //         'balance' => ($loan->amount + 5000) - 20000,
    //         'available_savings' => 1500
    //     ]);
    // }

    public function getLoanDetails($id)
    {
        $loan = Loan::findOrFail($id);

        if (!$loan) {
            return response()->json(['message' => 'No loan found'], 404);
        }

        $loanLimit = $loan->loanLimit;
        $percentage = $loan->percentage;

        $received = $loan->loanReceive()->sum('amount');
        $savings = $loan->loanReceive()->sum('savings_amount');
        $withdrawn = LoanSavingsWithdrawal::where('loan_id', $loan->id)->sum('amount'); // 🟠 মোট উত্তোলন
        $availableSavings = $savings - $withdrawn;
        $availableSavings = $availableSavings > 0 ? $availableSavings : 0; // নেগেটিভ হলে 0 দেখাবে

        $loanAmount = floatval($loan->amount);
        $percentageAmount = floatval(optional($percentage)->amount ?? 0);
        $installmentLimit = intval(optional($loanLimit)->limit ?? 0);

        $profit = ($loanAmount * $percentageAmount) / 100;
        $total = $loanAmount + $profit;
        $installment = $installmentLimit > 0 ? ($total / $installmentLimit) : 0;
        $balance = $total - $received;

        $loan_day = $loan->loan_day;
        $loan_date	 = $loan->loan_date;

        return response()->json([
            'loan_amount'        => $loanAmount,
            'percentage'         => $percentageAmount,
            'profit'             => round($profit, 2),
            'total'              => round($total, 2),
            'installment'        => round($installment, 2),
            'installment_limit'  => $installmentLimit,
            'received_amount'    => round($received, 2),
            'savings_amount'     => round($savings, 2),
            'available_savings'  => round($availableSavings, 2), // ✅ অবশিষ্ট সঞ্চয়
            'balance'            => round($balance, 2),
            'loan_day'            => $loan_day,
            'loan_date'            => $loan_date,
        ]);
    }
}
