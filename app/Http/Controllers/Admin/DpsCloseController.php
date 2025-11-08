<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dps;
use App\Models\DpsClose;
use App\Models\DpsMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DpsCloseController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:view dps-close')->only('index');
        $this->middleware('permission:create dps-close')->only(['create', 'store']);
        $this->middleware('permission:edit dps-close')->only(['edit', 'update']);
        $this->middleware('permission:delete dps-close')->only('destroy');
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Dps::with(['percentage'])
            ->withCount('dpsReceive')
            ->where('status', 1)
            ->get()
            ->filter(function ($dps) {
                if ($dps->percentage && $dps->percentage->type) {
                    $monthCount = $dps->percentage->type * 12;

                    return $dps->dpsReceive->count() == $monthCount;
                }
                return false;
            });


        $members = DpsMember::where('status', 1)->get();
        return view('admin.dpsmember.dps.close.index', compact('members', 'data'));
    }

    // DpsController.php
    public function getDpsAmount($dpsId)
    {
        $dps = Dps::with('dpsReceive')->findOrFail($dpsId);

        // dpsReceives relation এর amount এর যোগফল
        $totalReceived = $dps->dpsReceive->sum('amount');
        $dpsamount = $dps->amount;

        return response()->json([
            'amount' => $totalReceived,
            'dpsamount' => $dpsamount,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $members = DpsMember::where('status', 1)->get();
        return view('admin.dpsmember.dps.close.create', compact('members'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {

       
        $request->validate([
            'dps_id' => 'required|',
            'member_id' => 'required|',
            'amount' => 'required|numeric|min:1',
        ]);

        

        // নতুন ডাটা save
        $close = DpsClose::create([
            'member_id' => $request->member_id,
            'dps_id' => $request->dps_id,
            'amount' => $request->amount,
            'date' => now(), // ডাটাবেজে date ফিল্ড date/datetime হলে এটিই ব্যবহার করুন
            'status' => 'completed',
            'signature' => Auth::guard('admin')->user()->name,
        ]);

        // Dps এর status আপডেট করুন
        $dps = Dps::findOrFail($close->dps_id);
        $dps->status = 2;
        $dps->save();

        return back()->with('success', 'ডিপিএস উত্তোলন সম্পূর্ণ কমপ্লিট হয়েছে |');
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
