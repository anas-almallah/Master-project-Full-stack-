<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomFacility;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Auth;

class RoomTypeController extends Controller
{
    public function index()
    {
        $datas = RoomType::all();
        return view('admin.roomType.index', compact('datas'));
    }

    public function create()
    {
        $roomFacilities = RoomFacility::all();
        return view('admin.roomType.add', compact('roomFacilities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required',
            'Capacity' => 'required',
            'Bed' => 'required|string|max:255',
            'information' => 'required|string',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'foto2' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'foto3' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'foto4' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'foto5' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // رفع الصور
        $photos = [];
        for ($i = 1; $i <= 5; $i++) {
            $fileKey = $i === 1 ? 'foto' : 'foto'.$i;
            if ($request->hasFile($fileKey)) {
                $imgName = time().'_'.$fileKey.'_'.$request->$fileKey->getClientOriginalName();
                $request->$fileKey->move(public_path('images/tipekamar'), $imgName);
                $photos[$fileKey] = $imgName;
            } else {
                $photos[$fileKey] = null;
            }
        }

        $facilities = $request->facilities ? implode(',', $request->facilities) : null;

        $post = RoomType::create([
            'name' => $request->name,
            'price' => $request->price,
            'information' => $request->information,
            'facilities' => $facilities,
            'Capacity' => $request->Capacity,
            'Bed' => $request->Bed,
            'foto' => $photos['foto'],
            'foto2' => $photos['foto2'],
            'foto3' => $photos['foto3'],
            'foto4' => $photos['foto4'],
            'foto5' => $photos['foto5'],
        ]);

        return $post 
            ? redirect()->route('admin.roomtype.index')->with('message', 'Data created!')
            : redirect()->route('admin.roomtype.index')->with('message', 'Failed to create data!');
    }

    public function edit($id)
    {
        $data = RoomType::findOrFail($id);
        $roomFacilities = RoomFacility::all();

        $data->facilities = $data->facilities ? explode(',', $data->facilities) : [];

        return view('admin.roomType.edit', compact('data', 'roomFacilities'));
    }

    public function update(Request $request, $id)
    {
        $data = RoomType::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required',
            'Capacity' => 'required',
            'Bed' => 'required|string|max:255',
            'information' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'foto2' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'foto3' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'foto4' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'foto5' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photos = [];
        for ($i = 1; $i <= 5; $i++) {
            $fileKey = $i === 1 ? 'foto' : 'foto'.$i;
            if ($request->hasFile($fileKey)) {
                $imgName = time().'_'.$fileKey.'_'.$request->$fileKey->getClientOriginalName();
                $request->$fileKey->move(public_path('images/tipekamar'), $imgName);
                $photos[$fileKey] = $imgName;
            } else {
                $photos[$fileKey] = $data->$fileKey;
            }
        }

        $facilities = $request->facilities ? implode(',', $request->facilities) : null;

        $post = $data->update([
            'name' => $request->name,
            'price' => $request->price,
            'information' => $request->information,
            'facilities' => $facilities,
            'Capacity' => $request->Capacity,
            'Bed' => $request->Bed,
            'foto' => $photos['foto'],
            'foto2' => $photos['foto2'],
            'foto3' => $photos['foto3'],
            'foto4' => $photos['foto4'],
            'foto5' => $photos['foto5'],
        ]);

        return $post
            ? redirect()->route('admin.roomtype.index')->with('message', 'Data updated!')
            : redirect()->route('admin.roomtype.index')->with('message', 'Failed to update data!');
    }

    public function destroy($id)
    {
        RoomType::destroy($id);
        return redirect()->route('admin.roomtype.index')->with('message', 'Data deleted!');
    }

    public function detailRoom($id)
    {
        if (!Auth::check() || auth()->user()->role == 'customer') {
            $data = RoomType::findOrFail($id);
            $jumlahTersedia = Room::where('status', '=', 'v')->where('type_id', '=', $id)->count();
            return view('admin.roomType.detail-room', compact('data', 'jumlahTersedia'));
        } else {
            return redirect()->route('home');
        }
    }
}
