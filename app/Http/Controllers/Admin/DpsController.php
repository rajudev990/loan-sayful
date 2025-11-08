<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dps;
use App\Models\DpsMember;
use App\Models\DpsSetting;
use Illuminate\Http\Request;

class DpsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view dps')->only('index');
        $this->middleware('permission:create dps')->only(['create', 'store']);
        $this->middleware('permission:edit dps')->only(['edit', 'update']);
        $this->middleware('permission:delete dps')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Dps::with(['member', 'percentage', 'dpsReceive'])->latest()->get();
       
        return view('admin.dpsmember.dps.index', compact('data'));
    }



    /**
     * Show the form for creating a new resource.
     */
    // public function create()
    // {
    //     $members = DpsMember::where('status', 1)->get();
    //     $percentage = DpsSetting::where('status', 1)->get();
    //     return view('admin.dpsmember.dps.create', compact('members', 'percentage'));
    // }


    public function create()
    {
        $members = DpsMember::all();
        $percentage = DpsSetting::select('id', 'type', 'percentage')->where('status',1)->get(); // assume your model contains these fields

        return view('admin.dpsmember.dps.create', compact('members', 'percentage'));
    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            // 'serial'         => 'required|numeric|unique:dps,serial',
            'member_id'      => 'required|',
            'dps_type_id'  => 'required|',
            'amount'         => 'required|numeric|min:1',
            'status'         => 'required|in:1,0',
        ]);


        $data = $request->all();

        // নির্দিষ্ট member এর সর্বশেষ serial বের করা
        $lastSerial = Dps::where('member_id', $request->member_id)->max('serial');

        // নতুন serial হবে আগের থেকে +1, যদি আগের না থাকে তাহলে 1
        $data['serial'] = $lastSerial ? $lastSerial + 1 : 1;


        Dps::create($data);
        return redirect()->route('admin.dps.index')->with('success', 'তথ্য সফলভাবে সংরক্ষণ করা হয়েছে।');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Dps::findOrFail($id);
        $members = DpsMember::where('status', 1)->get();
        $percentage = DpsSetting::where('status', 1)->get();
        return view('admin.dpsmember.dps.edit', compact('data', 'members', 'percentage'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit(string $id)
    // {
    //     $data = Dps::findOrFail($id);
    //     $members = DpsMember::where('status', 1)->get();
    //     $percentage = DpsSetting::where('status', 1)->get();
    //     return view('admin.dpsmember.dps.edit', compact('data', 'members', 'percentage'));
    // }

    public function edit($id)
    {
        $dps = Dps::findOrFail($id);
        $members = DpsMember::all();
        $percentage = DpsSetting::where('status', 1)->get();
        $allPercentages = DpsSetting::select('id', 'percentage')->get();

        return view('admin.dpsmember.dps.edit', [
            'dps' => $dps,
            'members' => $members,
            'percentage' => $percentage,
            'allPercentages' => $allPercentages,
            'selectedPercentageId' => $dps->percentage_id // 👈 Add this
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, string $id)
    // {
    //     $data = Dps::findOrFail($id);
    //     $input = $request->all();
    //     $data->update($input);
    //     return redirect()->route('admin.dps.index')->with('success', 'তথ্য সফলভাবে আপডেট করা হয়েছে।');
    // }


    public function update(Request $request, string $id)
    {
        $dps = Dps::findOrFail($id);

        $data = $request->all();

         // নির্দিষ্ট member এর সর্বশেষ serial বের করা
        $lastSerial = Dps::where('member_id', $request->member_id)->max('serial');

        // নতুন serial হবে আগের থেকে +1, যদি আগের না থাকে তাহলে 1
        $data['serial'] = $lastSerial ? $lastSerial + 1 : 1;

        $dps->update($data);
        return redirect()->route('admin.dps.index')->with('success', 'তথ্য সফলভাবে আপডেট করা হয়েছে।');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Dps::findOrFail($id);

        $data->dpsReceive()->delete();
        $data->withdraws()->delete();

        $data->delete();
        return redirect()->back()->with('success', 'তথ্য সফলভাবে মুছে ফেলা হয়েছে।');
    }
    public function updateStatus(Request $request)
    {
        $item = Dps::findOrFail($request->id);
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

    public function getPercentages($loanLimitId)
    {
        $percentages = DpsSetting::where('type', $loanLimitId)->get(['id', 'percentage']);
        return response()->json($percentages);
    }
}
