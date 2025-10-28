<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $datas = Room::all();
        return view('admin.room.index', compact('datas'));
    }

    public function create()
    {
        $typeRooms = RoomType::all();
        return view('admin.room.add', compact('typeRooms'));
    }

    public function store(Request $request)
    {
        $post = Room::create([
            'type_id' => $request->type_id,
            'number' => $request->number,
        ]);

        if($post){
            return redirect()->route('admin.room.index')->with('message', 'Data created!');
        }else{
            return redirect()->route('admin.room.create')->with('message', 'Failed to create data!');
        }
    }

    public function edit($id)
    {
        $typeRooms = RoomType::all();
        $data = Room::find($id);
        return view('admin.room.edit',compact('data', 'typeRooms'));
    }

    public function update(Request $request, $id)
    {
        $post = Room::find($id)->update([
            'type_id' => $request->type_id,
            'number' => $request->number,
            'status' => $request->status,
        ]);

        if($post){
            return redirect()->route('admin.room.index')->with('message', 'Data updated!');
        }else{
            return redirect()->route('admin.room.index')->with('message', 'Failed to update data!');
        }
    }

    public function destroy($id)
    {
        Room::destroy($id);
        return redirect()->route('admin.room.index')->with('message', 'Data deleted!');
    }
}
