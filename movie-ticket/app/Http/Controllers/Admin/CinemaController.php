<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\Cinema;
use Illuminate\Http\Request;

class CinemaController extends Controller
{
    //
    public function index()
    {
        $cinemas = Cinema::all();
        return view('admin.cinemas.index', compact('cinemas'));
    }
    public function create()
    {
        return view('admin.cinemas.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'city' => 'required|string',
            'phone' => 'required|string|max:20',
            'image' => 'nullable|image',
        ]);
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
        }
        Cinema::create(
            [
                'name' => $request->name,
                'address' => $request->address,
                'city' => $request->city,
                'phone' => $request->phone,
                'image' => $imagePath,
            ]
        );
        return redirect()->route('admin.cinemas.index')->with('success', 'them thanh cong');
    }
    public function edit($id)
    {
        $cinema = Cinema::findOrFail($id);
        return view('admin.cinemas.create', compact('cinema'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'city' => 'required|string',
            'phone' => 'required|string|max:20',
            'image' => 'nullable|image',
        ]);
        $cinema = Cinema::findOrFail($id);

        //upload lai anh neu co
        if ($request->hasFile('image')) {
            //xoa anh cu neu có
            if ($cinema->image) {
                Storage::disk('public')->delete($cinema->image);
            }
            //cap nhat anh moi
            $imagePath = $request->file('image')->store('images', 'public');
            $cinema->image = $imagePath;
        }
        //cap nhat cac truong khac
        $cinema->name = $request->name;
        $cinema->address = $request->address;
        $cinema->city = $request->city;
        $cinema->phone = $request->phone;

        $cinema->save();
        return redirect()->route('admin.cinemas.index')->with('success', 'cap nhat thanh cong');
    }
    public function destroy($id)
    {
        $cinema = Cinema::findOrFail($id);
        if ($cinema->image) {
            Storage::disk('public')->delete($cinema->image);
        }
        $cinema->delete();
        return redirect()->route('admin.cinemas.index')->with('success', 'Xoa thanh cong');
    }
}
