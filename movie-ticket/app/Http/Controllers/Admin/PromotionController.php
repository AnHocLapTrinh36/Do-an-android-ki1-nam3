<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Storage;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
     public function index()
    {
        $promotions = Promotion::all();
        return view('admin.promotions.index', compact('promotions'));
    }
    public function create()
    {
        return view('admin.promotions.create');
    }
    public function store(Request $request)

    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'nullable|string',
            'poster' => 'nullable|image'
        ]);
        //xu ly uploat anh 
        $posterPath = null;
        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('posters', 'public');
        }
        Promotion::create(
            [
                'title' => $request->title,
                'content' => $request->content,
                'poster' => $posterPath
            ]
        );
        return redirect()->route('admin.promotions.index')->with('success', 'Them khuyen mai thanh cong');
    }
    public function edit($id)
    {
        $promotion = Promotion::findOrFail($id);
        return view('admin.promotions.create', compact('promotion'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'nullable|string',
            'poster' => 'nullable|image'
        ]);
        $promotion = Promotion::findOrFail($id);
        //upload lai anh neu co
        if ($request->hasFile('poster')) {
            if ($promotion->poster)
                Storage::disk('public')->delete($promotion->poster);
            $posterPath = $request->file('poster')->store('posters', 'public');
            $promotion->poster = $posterPath;
        }
        //cap nhat cac truong khac
        $promotion->title = $request->title;
        $promotion->content = $request->content;
        $promotion->save();
        return redirect()->route('admin.promotions.index')->with('success', 'Cập nhật Khuyến mãi thành công');
    }
    public function destroy($id)
    {
        $promotion = Promotion::findOrFail($id);
        if ($promotion->poster)
            Storage::disk('public')->delete($promotion->poster);
        $promotion->delete();
        return redirect()->route('admin.promotions.index')->with('success', 'Xóa khuyến mãi  thành công');
    }
}
