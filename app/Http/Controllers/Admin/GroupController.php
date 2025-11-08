<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use Illuminate\Http\Request;

class GroupController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:view group')->only('index');
        $this->middleware('permission:create group')->only(['create', 'store']);
        $this->middleware('permission:edit group')->only(['edit', 'update']);
        $this->middleware('permission:delete group')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Group::all();
        return view('admin.groups.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.groups.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:groups,name',
        ]);
        $data = $request->all();
        Group::create($data);

        return redirect()->route('admin.groups.index')->with('success', 'তথ্য সফলভাবে সংরক্ষণ করা হয়েছে।');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Group::findOrFail($id);
        return view('admin.groups.edit',compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Group::findOrFail($id);
        return view('admin.groups.edit',compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = Group::findOrFail($id);
        $request->validate([
            'name' => 'required|unique:groups,name, ' . $data->id,
        ]);
        $update = $request->all();
        $data->update($update);

        return redirect()->route('admin.groups.index')->with('success', 'তথ্য সফলভাবে আপডেট করা হয়েছে।');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Group::findOrFail($id);
        $data->delete();
        return redirect()->back()->with('success', 'তথ্য সফলভাবে মুছে ফেলা হয়েছে।');
    }


    public function updateStatus(Request $request)
    {
        $item = Group::findOrFail($request->id);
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
