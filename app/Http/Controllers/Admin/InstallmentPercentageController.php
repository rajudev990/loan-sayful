<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstallmentPercentage;
use Illuminate\Http\Request;

class InstallmentPercentageController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view percentage')->only('index');
        $this->middleware('permission:create percentage')->only(['create', 'store']);
        $this->middleware('permission:edit percentage')->only(['edit', 'update']);
        $this->middleware('permission:delete percentage')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $data = InstallmentPercentage::first();
        $data = InstallmentPercentage::all();
        return view('admin.percentage.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.percentage.create');
    }

    public function store(Request $request)
    {

        $data = $request->all();
        InstallmentPercentage::create($data);
        return redirect()->route('admin.percentages.index')->with('success', 'তথ্য সফলভাবে সংরক্ষণ করা হয়েছে।');

        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = InstallmentPercentage::findOrFail($id);
        return view('admin.percentage.edit',compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = InstallmentPercentage::findOrFail($id);
        return view('admin.percentage.edit',compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = InstallmentPercentage::findOrFail($id);
        $input = $request->all();
        $data->update($input);
        return redirect()->route('admin.percentages.index')->with('success', 'তথ্য সফলভাবে আপডেট করা হয়েছে।');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = InstallmentPercentage::findOrFail($id);
        $data->delete();
        return redirect()->back()->with('success', 'তথ্য সফলভাবে মুছে ফেলা হয়েছে।');

    }
    public function updateStatus(Request $request)
    {
        $item = InstallmentPercentage::findOrFail($request->id);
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
