<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dps;
use App\Models\DpsMember;
use App\Models\DpsReceive;
use App\Models\DpsWithdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;

class DpsReceiveController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view dps-receive')->only('index');
        $this->middleware('permission:create dps-receive')->only(['create', 'store']);
        $this->middleware('permission:edit dps-receive')->only(['edit', 'update']);
        $this->middleware('permission:delete dps-receive')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = DpsReceive::with('member')->latest()->get(); // Eager loading for efficiency
        return view('admin.dpsmember.dps.receive.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $members = DpsMember::where('status', 1)->get();

        $members = DpsMember::whereHas('dps', function ($q) {
            $q->where('status', 1);
        })->where('status', 1)->get();

        // dd($members);

        return view('admin.dpsmember.dps.receive.create', compact('members'));
    }




    public function store(Request $request)
    {
        // Validation
        $validator = Validator::make($request->all(), [
            'serial'          => 'required|numeric|unique:dps_receives,serial',
            'member_id'       => 'required|exists:dps_members,id',
            'member_loan'     => 'required|exists:dps,id',
            'amount'          => 'required|numeric|min:0',
            'savings_amount'  => 'required|numeric|min:0',
            'date'            => 'required|date',
            'status'          => 'required|in:0,1',
            'signature'       => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Fetch DPS
        $dps = Dps::with('percentage')->findOrFail($request->member_loan);

        $requestDate = \Carbon\Carbon::parse($request->date);
        $dpsStartDate = \Carbon\Carbon::parse($dps->dps_date);

        // Check: তারিখ dps_date এর আগে না হয়
        if ($requestDate->lt($dpsStartDate)) {
            return redirect()->back()->with('error', 'ডিপিএস শুরুর আগের তারিখ গ্রহণযোগ্য নয়।')->withInput();
        }

        // Check: কিস্তি শুধুমাত্র প্রতি মাসের নির্দিষ্ট তারিখে (day) দেওয়া যাবে
        if ($requestDate->day !== $dpsStartDate->day) {
            return redirect()->back()->with('error', 'শুধুমাত্র প্রতি মাসের ' . $dpsStartDate->day . ' তারিখেই কিস্তি গ্রহণ করা যাবে।')->withInput();
        }


        // ✅ Check: পূর্বেই কিস্তি দেওয়া হয়েছে কি না
        $alreadyExists = DpsReceive::where('dps_id', $dps->id)
            ->whereDate('date', $requestDate)
            ->exists();

        if ($alreadyExists) {
            return redirect()->back()->with('error', 'এই নির্দিষ্ট তারিখে ইতোমধ্যে কিস্তি গ্রহণ করা হয়েছে।')->withInput();
        }

        // ✅ Check: সর্বমোট টাকার সীমা অতিক্রম করছে কিনা
        $profit = ($dps->amount * $dps->percentage->percentage) / 100;
        // $totalPayable = $dps->amount + $profit;
        $totalPayable = $dps->amount;
        $alreadyReceived = DpsReceive::where('dps_id', $dps->id)->sum('amount');
        // dd($totalPayable .'-' . $alreadyReceived);

        if ($dps->dpsReceive->count() >= $dps->dps_type_id * 12) {
            return redirect()->back()->with('error', 'এই ডিপিএস-এর সব কিস্তি ইতোমধ্যে গ্রহণ করা হয়েছে।')->withInput();
        }

        // ✅ Save
        DpsReceive::create([
            'serial'          => $request->serial,
            'member_id'       => $request->member_id,
            'dps_id'          => $dps->id,
            'amount'          => $request->amount,
            'savings_amount'  => $request->savings_amount,
            'date'            => $request->date,
            'status'          => $request->status,
            'signature'       => $request->signature,
        ]);

        return redirect()->route('admin.dps-receive.index')->with('success', 'ডিপিএস গ্রহণ সফলভাবে সংরক্ষণ করা হয়েছে।');
    }




    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $receive = DpsReceive::findOrFail($id);
        $members = DpsMember::where('status', 1)->get();

        // সদস্যের ডিপিএস গুলি
        $memberDps = Dps::where('member_id', $receive->member_id)->get();

        return view('admin.dpsmember.dps.receive.edit', compact('receive', 'members', 'memberDps'));
    }

    /**
     * Show the form for editing the specified resource.
     */

    // Edit method
    public function edit($id)
    {
        $receive = DpsReceive::findOrFail($id);
        // $members = DpsMember::where('status', 1)->get();

        $members = DpsMember::whereHas('dps', function ($q) {
            $q->where('status', 1);
        })->where('status', 1)->get();

        // সদস্যের ডিপিএস গুলি
        $memberDps = Dps::where('member_id', $receive->member_id)->get();

        return view('admin.dpsmember.dps.receive.edit', compact('receive', 'members', 'memberDps'));
    }

    public function update(Request $request, $id)
    {
        $receive = DpsReceive::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'serial'          => 'required|numeric|unique:dps_receives,serial,' . $id,
            'member_id'       => 'required|exists:dps_members,id',
            'member_loan'     => 'required|exists:dps,id',
            'amount'          => 'required|numeric|min:0',
            'savings_amount'  => 'required|numeric|min:0',
            'date'            => 'required|date',
            'status'          => 'required|in:0,1',
            'signature'       => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $dps = Dps::with('percentage')->findOrFail($request->member_loan);
        $requestDate = \Carbon\Carbon::parse($request->date);
        $dpsStartDate = \Carbon\Carbon::parse($dps->dps_date);

        if ($requestDate->lt($dpsStartDate)) {
            return redirect()->back()->with('error', 'ডিপিএস শুরুর আগের তারিখ গ্রহণযোগ্য নয়।')->withInput();
        }

        if ($requestDate->day !== $dpsStartDate->day) {
            return redirect()->back()->with('error', 'শুধুমাত্র প্রতি মাসের ' . $dpsStartDate->day . ' তারিখেই কিস্তি গ্রহণ করা যাবে।')->withInput();
        }

        $alreadyExists = DpsReceive::where('dps_id', $dps->id)
            ->whereDate('date', $requestDate)
            ->where('id', '!=', $id) // নিজেকে বাদ দিয়ে চেক
            ->exists();

        if ($alreadyExists) {
            return redirect()->back()->with('error', 'এই নির্দিষ্ট তারিখে ইতোমধ্যে কিস্তি গ্রহণ করা হয়েছে।')->withInput();
        }

        $profit = ($dps->amount * $dps->percentage->percentage) / 100;
        $totalPayable = $dps->amount + $profit;
        $alreadyReceived = DpsReceive::where('dps_id', $dps->id)
            ->where('id', '!=', $id)
            ->sum('amount');

        if ($alreadyReceived + $request->amount > $totalPayable) {
            return redirect()->back()->with('error', 'এই কিস্তি যোগ করলে সর্বমোট সীমা অতিক্রম করবে।')->withInput();
        }

        $receive->update([
            'serial'         => $request->serial,
            'member_id'      => $request->member_id,
            'dps_id'         => $dps->id,
            'amount'         => $request->amount,
            'savings_amount' => $request->savings_amount,
            'date'           => $request->date,
            'status'         => $request->status,
            'signature'      => $request->signature,
        ]);

        return redirect()->route('admin.dps-receive.index')->with('success', 'ডিপিএস তথ্য সফলভাবে আপডেট করা হয়েছে।');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = DpsReceive::findOrFail($id);
        $data->delete();
        return redirect()->back()->with('success', 'তথ্য সফলভাবে মুছে ফেলা হয়েছে।');
    }
    public function updateStatus(Request $request)
    {
        $item = DpsReceive::findOrFail($request->id);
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

    // AJAX: সদস্য অনুযায়ী ডিপিএস লোড
    public function getMemberDp($memberId)
    {
        $dps = Dps::where('member_id', $memberId)->select('id', 'serial')->get();
        return response()->json($dps);
    }

    // AJAX: নির্দিষ্ট ডিপিএস-এর ডিটেইলস
    public function getDpsDetails($dpsId)
    {
        $dps = Dps::with('percentage')->findOrFail($dpsId);

        $profit = ($dps->amount * $dps->percentage->percentage) / 100;
        $total = $dps->amount;
        // $total = $dps->amount + $profit;
        $installmentLimit = $dps->percentage->type * 12; // assuming type = year
        $installment = $total / $installmentLimit;

        $receivedAmount = DpsReceive::where('dps_id', $dps->id)->sum('amount');
        $withdrawAmount = DpsWithdrawal::where('dps_id', $dps->id)->sum('amount');

        $receivedSavingsAmount = DpsReceive::where('dps_id', $dps->id)->sum('savings_amount');

        $balance = $total - $receivedAmount;
        $availableSavings = $receivedSavingsAmount - $withdrawAmount;

        return response()->json([
            'loan_amount' => $dps->amount,
            'percentage' => $dps->percentage->percentage,
            'profit' => $profit,
            'total' => $total,
            'installment_limit' => $installmentLimit,
            'installment' => $installment,
            'received_amount' => $receivedAmount,
            'balance' => $balance,
            'available_savings' => $availableSavings,
            'dps_date' => $dps->dps_date,
        ]);
    }

    // DpsController.php
    // DpsController.php
public function memberDpsDetails($memberId)
{
    $dps = Dps::with('percentage')
        ->where('member_id', $memberId)
        ->where('status', 1)
        ->first();

    if (!$dps) {
        return response()->json(['error' => 'DPS পাওয়া যায়নি'], 404);
    }

    // লাভ
    $profit = ($dps->amount * $dps->percentage->percentage) / 100;

    // সর্বমোট
    $total = $dps->amount; 
    // চাইলে profit যোগ করতে পারেন → $dps->amount + $profit

    // কিস্তি সংখ্যা (type = year হলে)
    $installmentLimit = $dps->percentage->type * 12; 
    $installment = $installmentLimit > 0 ? $total / $installmentLimit : 0;

    // মোট আদায়
    $receivedAmount = $dps->dpsReceive()->sum('amount');

    // মোট উত্তোলন
    $withdrawAmount = DpsWithdrawal::where('dps_id', $dps->id)->sum('amount');

    // মোট সঞ্চয় আদায়
    $receivedSavingsAmount = $dps->dpsReceive()->sum('savings_amount');

    // অবশিষ্ট টাকা
    $balance = $total - $receivedAmount;

    // অবশিষ্ট সঞ্চয় (সঞ্চয় - উত্তোলন)
    $availableSavings = $receivedSavingsAmount - $withdrawAmount;

    return response()->json([
        'loan_amount'        => $dps->amount,
        'percentage'         => $dps->percentage->percentage,
        'profit'             => $profit,
        'total'              => $total,
        'installment_limit'  => $installmentLimit,
        'installment'        => $installment,
        'received_amount'    => $receivedAmount,
        'balance'            => $balance,
        'available_savings'  => $availableSavings,
        'dps_date'           => $dps->dps_date,
        'dps_id'             => $dps->id,       // <-- এটা যোগ করলাম
        'dps_serial'         => $dps->serial ?? null, // যদি serial ফিল্ড থাকে
    ]);
}

}
