<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DpsSetting;
use Illuminate\Http\Request;

class DpsSettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view investment')->only('index');
        $this->middleware('permission:create investment')->only(['create', 'store']);
        $this->middleware('permission:edit investment')->only(['edit', 'update']);
        $this->middleware('permission:delete investment')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $data = LoanLimit::all();
        $data = DpsSetting::all();
        return view('admin.dps-setting.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.dps-setting.create');
    }

    public function store(Request $request)
    {

        // Step 1: Validate input
        $request->validate([
            'type' => 'required|string|max:255',
            'percentage' => 'required|numeric|min:0',
        ]);

        // Step 2: Check if this combination already exists
        $exists = DpsSetting::where('type', $request->type)
            ->where('percentage', $request->percentage)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'এই ধরনের এবং শতকরা হার এর তথ্য ইতিমধ্যে সংরক্ষিত আছে।');
        }

        // Step 3: Store the new record
        DpsSetting::create($request->only('type', 'percentage'));

        return redirect()->route('admin.dps-settings.index')
            ->with('success', 'তথ্য সফলভাবে সংরক্ষণ করা হয়েছে।');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = DpsSetting::findOrFail($id);
        return view('admin.dps-setting.edit', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = DpsSetting::findOrFail($id);
        return view('admin.dps-setting.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = DpsSetting::findOrFail($id);

        // Step 1: Validate input
        $request->validate([
            'type' => 'required|string|max:255',
            'percentage' => 'required|numeric|min:0',
        ]);

        // Step 2: Check if same type and percentage exists in another record
        $exists = DpsSetting::where('type', $request->type)
            ->where('percentage', $request->percentage)
            ->where('id', '!=', $id)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'এই ধরনের এবং শতকরা হার এর তথ্য ইতিমধ্যে সংরক্ষিত আছে।');
        }

        // Step 3: Update the record
        $data->update([
            'type' => $request->type,
            'percentage' => $request->percentage,
        ]);

        return redirect()->route('admin.dps-settings.index')->with('success', 'তথ্য সফলভাবে আপডেট করা হয়েছে।');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = DpsSetting::findOrFail($id);
        $data->delete();
        return redirect()->back()->with('success', 'তথ্য সফলভাবে মুছে ফেলা হয়েছে।');
    }
    public function updateStatus(Request $request)
    {
        $item = DpsSetting::findOrFail($request->id);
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
