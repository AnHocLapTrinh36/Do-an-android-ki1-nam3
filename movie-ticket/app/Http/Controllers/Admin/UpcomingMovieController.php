<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\UpcomingMovie;
use Illuminate\Http\Request;

class UpcomingMovieController extends Controller
{
    
     public function index()
    {
        $upcomingMovies = UpcomingMovie::all();
        return view('admin.upcomingMovies.index', compact('upcomingMovies'));
    }
    public function create()
    {
        return view('admin.upcomingMovies.create');
    }
    public function store(Request $request)

    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'nullable|string',
            'poster' => 'nullable|image',
            'release_date'=>'required|date'
        ]);
        //xu ly uploat anh 
        $posterPath = null;
        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('posters', 'public');
        }
        UpcomingMovie::create(
            [
                'title' => $request->title,
                'content' => $request->content,
                'poster' => $posterPath,
                'release_date'=>$request->release_date,
            ]
        );
        return redirect()->route('admin.upcomingMovies.index')->with('success', 'Them khuyen mai thanh cong');
    }
    public function edit($id)
    {
        $upcomingMovie = UpcomingMovie::findOrFail($id);
        return view('admin.upcomingMovies.create', compact('upcomingMovie'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'nullable|string',
            'poster' => 'nullable|image',
            'release_date'=>'required|date',
        ]);
        $upcomingMovie = UpcomingMovie::findOrFail($id);
        //upload lai anh neu co
        if ($request->hasFile('poster')) {
            if ($upcomingMovie->poster)
                Storage::disk('public')->delete($upcomingMovie->poster);
            $posterPath = $request->file('poster')->store('posters', 'public');
            $upcomingMovie->poster = $posterPath;
        }
        //cap nhat cac truong khac
        $upcomingMovie->title = $request->title;
        $upcomingMovie->content = $request->content;
        $upcomingMovie->release_date=$request->release_date;
        $upcomingMovie->save();
        return redirect()->route('admin.upcomingMovies.index')->with('success', 'Cập nhật Khuyến mãi thành công');
    }
    public function destroy($id)
    {
        $upcomingMovie = UpcomingMovie::findOrFail($id);
        if ($upcomingMovie->poster)
            Storage::disk('public')->delete($upcomingMovie->poster);
        $upcomingMovie->delete();
        return redirect()->route('admin.upcomingMovies.index')->with('success', 'Xóa khuyến mãi  thành công');
    }
}
