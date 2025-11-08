<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\EmployeSalary;
use Illuminate\Http\Request;

class EmployeSalaryController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view salary')->only('index');
        $this->middleware('permission:create salary')->only(['create', 'store']);
        $this->middleware('permission:edit salary')->only(['edit', 'update']);
        $this->middleware('permission:delete salary')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $data = EmployeSalary::all();
        $data = EmployeSalary::where('status', 1)->orderBy('date', 'desc')->get();
        return view('admin.employe-salary.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $staff = Admin::all();
        return view('admin.employe-salary.create',compact('staff'));
    }

    public function store(Request $request)
    {

        $data = $request->all();
        $data['created'] = auth()->guard('admin')->user()->name;
        EmployeSalary::create($data);
        return redirect()->route('admin.employe-salary.index')->with('success', 'তথ্য সফলভাবে সংরক্ষণ করা হয়েছে।');

        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = EmployeSalary::findOrFail($id);
        $staff = Admin::all();
        return view('admin.employe-salary.edit',compact('data','staff'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = EmployeSalary::findOrFail($id);
        $staff = Admin::all();
        return view('admin.employe-salary.edit',compact('data','staff'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = EmployeSalary::findOrFail($id);
        $input = $request->all();
        $input['created'] = auth()->guard('admin')->user()->name;
        $data->update($input);
        return redirect()->route('admin.employe-salary.index')->with('success', 'তথ্য সফলভাবে আপডেট করা হয়েছে।');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = EmployeSalary::findOrFail($id);
        $data->delete();
        return redirect()->back()->with('success', 'তথ্য সফলভাবে মুছে ফেলা হয়েছে।');

    }
    public function updateStatus(Request $request)
    {
        $item = EmployeSalary::findOrFail($request->id);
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
