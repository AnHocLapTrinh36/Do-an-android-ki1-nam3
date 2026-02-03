<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;
class NewsController extends Controller
{
    //
    
     public function index()
    {
        $newList = News::all();
        return view('admin.newsList.index', compact('newList'));
    }
    public function create()
    {
        return view('admin.newsList.create');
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
        News::create(
            [
                'title' => $request->title,
                'content' => $request->content,
                'poster' => $posterPath
            ]
        );
        return redirect()->route('admin.newsList.index')->with('success', 'Them khuyen mai thanh cong');
    }
    public function edit($id)
    {
        $news = News::findOrFail($id);
        return view('admin.newsList.create', compact('news'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'nullable|string',
            'poster' => 'nullable|image'
        ]);
        $News = News::findOrFail($id);
        //upload lai anh neu co
        if ($request->hasFile('poster')) {
            if ($News->poster)
                Storage::disk('public')->delete($News->poster);
            $posterPath = $request->file('poster')->store('posters', 'public');
            $News->poster = $posterPath;
        }
        //cap nhat cac truong khac
        $News->title = $request->title;
        $News->content = $request->content;
        $News->save();
        return redirect()->route('admin.newsList.index')->with('success', 'Cập nhật Khuyến mãi thành công');
    }
    public function destroy($id)
    {
        $news = News::findOrFail($id);
        if ($news->poster)
            Storage::disk('public')->delete($news->poster);
        $news->delete();
        return redirect()->route('admin.newsList.index')->with('success', 'Xóa khuyến mãi  thành công');
    }
}
