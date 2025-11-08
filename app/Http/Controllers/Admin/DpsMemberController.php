<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ImageHelper;
use App\Http\Controllers\Controller;
use App\Models\DpsMember;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class DpsMemberController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view dps-member')->only('index');
        $this->middleware('permission:create dps-member')->only(['create', 'store']);
        $this->middleware('permission:edit dps-member')->only(['edit', 'update']);
        $this->middleware('permission:delete dps-member')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = DpsMember::all();
        return view('admin.dpsmember.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.dpsmember.create');
    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'serial' => 'required|numeric|unique:dps_members,serial',
            'phone'         => 'required|numeric|digits_between:10,14|unique:dps_members,phone',
            'dob'           => 'required|date|before:today',
            'address'       => 'nullable|string|max:255',
            'gender'        => 'required|in:Male,Female,Others',
            'status'        => 'required|in:1,0',
            'image'         => 'nullable|',
            'national_id'   => 'nullable|',
            'f_image'         => 'nullable|',
            'f_national_id'         => 'nullable|',
            'm_image'         => 'nullable|',
            'm_national_id'         => 'nullable|',
            'file_1'         => 'nullable|',
            'file_2'         => 'nullable|',
            'file_3'         => 'nullable|',
            'file_4'         => 'nullable|',
        ]);

        $data = $request->all();

        $image = $request->hasFile('image') ? ImageHelper::uploadImage($request->file('image')) : null;
        $nid = $request->hasFile('national_id') ? ImageHelper::uploadImage($request->file('national_id')) : null;

        $father = $request->hasFile('f_image') ? ImageHelper::uploadImage($request->file('f_image')) : null;
        $father_nid = $request->hasFile('f_national_id') ? ImageHelper::uploadImage($request->file('f_national_id')) : null;

        $mother = $request->hasFile('m_image') ? ImageHelper::uploadImage($request->file('m_image')) : null;
        $mother_nid = $request->hasFile('m_national_id') ? ImageHelper::uploadImage($request->file('m_national_id')) : null;


        $file_1 = $request->hasFile('file_1') ? ImageHelper::uploadImage($request->file('file_1')) : null;
        $file_2 = $request->hasFile('file_2') ? ImageHelper::uploadImage($request->file('file_2')) : null;
        $file_3 = $request->hasFile('file_3') ? ImageHelper::uploadImage($request->file('file_3')) : null;
        $file_4 = $request->hasFile('file_4') ? ImageHelper::uploadImage($request->file('file_4')) : null;

        $data['image'] = $image;
        $data['national_id'] = $nid;

        $data['f_image'] = $father;
        $data['f_national_id'] = $father_nid;

        $data['m_image'] = $mother;
        $data['m_national_id'] = $mother_nid;

        $data['file_1'] = $file_1;
        $data['file_2'] = $file_2;
        $data['file_3'] = $file_3;
        $data['file_4'] = $file_4;


        DpsMember::create($data);
        return redirect()->route('admin.dps-members.index')->with('success', 'তথ্য সফলভাবে সংরক্ষণ করা হয়েছে।');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = DpsMember::findOrFail($id);
        return view('admin.dpsmember.edit', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = DpsMember::findOrFail($id);
        return view('admin.dpsmember.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $data = DpsMember::findOrFail($id);

        $validated = $request->validate([
            'name'         => 'required|string|max:100',
            'serial'       => [
                'required',
                'numeric',
                Rule::unique('dps_members', 'serial')->ignore($data->id),
            ],
            'phone'        => [
                'required',
                'numeric',
                'digits_between:10,14',
                Rule::unique('dps_members', 'phone')->ignore($data->id),
            ],
            'dob'          => 'required|date|before:today',
            'address'      => 'nullable|string|max:255',
            'national_id'  => 'nullable|string|max:50',
            'gender'       => 'required|in:Male,Female,Others',
            'status'       => 'required|in:1,0',
            'image'        => 'nullable|',
        ]);



        $image = $request->hasFile('image') ? ImageHelper::uploadImage($request->file('image')) : null;
        $nid = $request->hasFile('national_id') ? ImageHelper::uploadImage($request->file('national_id')) : null;
        $father = $request->hasFile('f_image') ? ImageHelper::uploadImage($request->file('f_image')) : null;
        $father_nid = $request->hasFile('f_national_id') ? ImageHelper::uploadImage($request->file('f_national_id')) : null;
        $mother = $request->hasFile('m_image') ? ImageHelper::uploadImage($request->file('m_image')) : null;
        $mother_nid = $request->hasFile('m_national_id') ? ImageHelper::uploadImage($request->file('m_national_id')) : null;
        $file_1 = $request->hasFile('file_1') ? ImageHelper::uploadImage($request->file('file_1')) : null;
        $file_2 = $request->hasFile('file_2') ? ImageHelper::uploadImage($request->file('file_2')) : null;
        $file_3 = $request->hasFile('file_3') ? ImageHelper::uploadImage($request->file('file_3')) : null;
        $file_4 = $request->hasFile('file_4') ? ImageHelper::uploadImage($request->file('file_4')) : null;


        if ($request->hasFile('image') && $data->image) {
            Storage::disk('public')->delete($data->image);
        }

        if ($request->hasFile('national_id') && $data->national_id) {
            Storage::disk('public')->delete($data->national_id);
        }

        if ($request->hasFile('f_image') && $data->f_image) {
            Storage::disk('public')->delete($data->f_image);
        }

        if ($request->hasFile('f_national_id') && $data->f_national_id) {
            Storage::disk('public')->delete($data->f_national_id);
        }

        if ($request->hasFile('m_image') && $data->m_image) {
            Storage::disk('public')->delete($data->m_image);
        }

        if ($request->hasFile('m_national_id') && $data->m_national_id) {
            Storage::disk('public')->delete($data->m_national_id);
        }

        if ($request->hasFile('file_1') && $data->file_1) {
            Storage::disk('public')->delete($data->file_1);
        }
        if ($request->hasFile('file_2') && $data->file_2) {
            Storage::disk('public')->delete($data->file_2);
        }
        if ($request->hasFile('file_3') && $data->file_3) {
            Storage::disk('public')->delete($data->file_3);
        }
        if ($request->hasFile('file_4') && $data->file_4) {
            Storage::disk('public')->delete($data->file_4);
        }

        $input = $request->all();


        if ($image) {
            $input['image'] = $image;
        }

        if ($nid) {
            $input['national_id'] = $nid;
        }

        if ($father) {
            $input['f_image'] = $father;
        }
        if ($father_nid) {
            $input['f_national_id'] = $father_nid;
        }
        if ($mother) {
            $input['m_image'] = $mother;
        }
        if ($mother_nid) {
            $input['m_national_id'] = $mother_nid;
        }
        if ($file_1) {
            $input['file_1'] = $file_1;
        }
        if ($file_2) {
            $input['file_2'] = $file_2;
        }
        if ($file_3) {
            $input['file_3'] = $file_3;
        }
        if ($file_4) {
            $input['file_4'] = $file_4;
        }

        $data->update($input);
        return redirect()->route('admin.dps-members.index')->with('success', 'তথ্য সফলভাবে আপডেট করা হয়েছে।');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = DpsMember::findOrFail($id);

        if ($data->image) {
            Storage::disk('public')->delete($data->image);
        }
        if ($data->national_id) {
            Storage::disk('public')->delete($data->national_id);
        }
        if ($data->f_image) {
            Storage::disk('public')->delete($data->f_image);
        }
        if ($data->f_national_id) {
            Storage::disk('public')->delete($data->f_national_id);
        }
        if ($data->m_image) {
            Storage::disk('public')->delete($data->m_image);
        }
        if ($data->m_national_id) {
            Storage::disk('public')->delete($data->m_national_id);
        }
        if ($data->file_1) {
            Storage::disk('public')->delete($data->file_1);
        }
        if ($data->file_2) {
            Storage::disk('public')->delete($data->file_2);
        }
        if ($data->file_3) {
            Storage::disk('public')->delete($data->file_3);
        }
        if ($data->file_4) {
            Storage::disk('public')->delete($data->file_4);
        }

        $data->delete();
        return redirect()->back()->with('success', 'তথ্য সফলভাবে মুছে ফেলা হয়েছে।');
    }
    public function updateStatus(Request $request)
    {
        $item = DpsMember::findOrFail($request->id);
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
