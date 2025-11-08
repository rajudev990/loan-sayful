<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ImageHelper;
use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\InstallmentPercentage;
use App\Models\Loan;
use App\Models\LoanLimit;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LoanController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view loan')->only('index');
        $this->middleware('permission:create loan')->only(['create', 'store']);
        $this->middleware('permission:edit loan')->only(['edit', 'update']);
        $this->middleware('permission:delete loan')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Loan::with(['member', 'loanLimit', 'percentage', 'loanReceive'])->get();
        return view('admin.member.loan.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $members = Member::where('status', 1)->get();
        $percentage = InstallmentPercentage::where('status', 1)->get();
        $loan_limits = LoanLimit::where('status', 1)->get();
        $groups = Group::where('status', 1)->get();
        return view('admin.member.loan.create', compact('members', 'percentage', 'loan_limits', 'groups'));
    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            // 'serial'         => 'required|numeric|unique:loans,serial',
            'member_id'      => 'required|exists:members,id',
            'loan_limit_id'  => 'required|exists:loan_limits,id',
            'percentage_id'  => 'required|exists:installment_percentages,id',
            'amount'         => 'required|numeric|min:1',
            'status'         => 'required|in:1,0',
            'loan_day'       => 'required',
            'loan_date'      => 'required',
        ]);

        $data = $request->all();

        // নির্দিষ্ট member এর সর্বশেষ serial বের করা
        $lastSerial = Loan::where('member_id', $request->member_id)->max('serial');

        // নতুন serial হবে আগের থেকে +1, যদি আগের না থাকে তাহলে 1
        $data['serial'] = $lastSerial ? $lastSerial + 1 : 1;

        Loan::create($data);
        return redirect()->route('admin.loans.index')->with('success', 'তথ্য সফলভাবে সংরক্ষণ করা হয়েছে।');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Loan::findOrFail($id);
        $members = Member::where('status', 1)->get();
        $percentage = InstallmentPercentage::where('status', 1)->get();
        $loan_limits = LoanLimit::where('status', 1)->get();
        return view('admin.member.loan.edit', compact('data', 'members', 'percentage', 'loan_limits'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Loan::findOrFail($id);
        $members = Member::where('status', 1)->get();
        $percentage = InstallmentPercentage::where('status', 1)->get();
        $loan_limits = LoanLimit::where('status', 1)->get();
        $groups = Group::where('status', 1)->get(); // ✅ Group যুক্ত করলেন

        return view('admin.member.loan.edit', compact('data', 'members', 'percentage', 'loan_limits', 'groups'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = Loan::findOrFail($id);


        $input = $request->all();

    
        // নির্দিষ্ট member এর সর্বশেষ serial বের করা
        $lastSerial = Loan::where('member_id', $request->member_id)->max('serial');

        // নতুন serial হবে আগের থেকে +1, যদি আগের না থাকে তাহলে 1
        $input['serial'] = $lastSerial ? $lastSerial + 1 : 1;


        $data->update($input);
        return redirect()->route('admin.loans.index')->with('success', 'তথ্য সফলভাবে আপডেট করা হয়েছে।');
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
}
