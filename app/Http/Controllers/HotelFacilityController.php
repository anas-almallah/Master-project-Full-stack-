<?php

namespace App\Http\Controllers;

use App\Models\HotelFacility;
use Illuminate\Http\Request;

class HotelFacilityController extends Controller
{
    public function index()
    {
        $datas = HotelFacility::all();
        return view('admin.hotelfacility.index', compact('datas'));
    }

    public function create()
    {
        return view('admin.hotelfacility.add');
    }

    public function store(Request $request)
    {
        $post = HotelFacility::create($request->all());

        if($post){
            return redirect()->route('admin.hotelfacility.index')->with('message', 'Data created!');
        }else{
            return redirect()->route('admin.hotelfacility.index')->with('message', 'Failed to create data!');
        }
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $data = HotelFacility::find($id);
        return view('admin.hotelfacility.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $post = HotelFacility::find($id)->update($request->all());

        if($post){
            return redirect()->route('admin.hotelfacility.index')->with('message', 'Data updated!');
        }else{
            return redirect()->route('admin.hotelfacility.index')->with('message', 'Failed to update data!');
        }
    }

    public function destroy($id)
    {
        HotelFacility::destroy($id);
        return redirect()->route('admin.hotelfacility.index')->with('message', 'Data deleted!');
    }
}
