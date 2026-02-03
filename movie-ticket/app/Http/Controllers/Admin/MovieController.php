<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
    //
    public function index()
    {
        $movies = Movie::all();
        return view('admin.movies.index', compact('movies'));
    }
    public function create()
    {
        return view('admin.movies.create');
    }
    public function store(Request $request)

    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'duration' => 'required|integer',
            'is_showing' => 'required|boolean',
            'release_date' => 'required|date',
            'poster' => 'nullable|image'
        ]);
        //xu ly uploat anh 
        $posterPath = null;
        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('posters', 'public');
        }
        Movie::create(
            [
                'title' => $request->title,
                'description' => $request->description,
                'duration' => $request->duration,
                'is_showing' => $request->is_showing,
                'release_date' => $request->release_date,
                'poster' => $posterPath
            ]
        );
        return redirect()->route('admin.movies.index')->with('success', 'Them phim thanh cong');
    }
    public function edit($id)
    {
        $movie = Movie::findOrFail($id);
        return view('admin.movies.create', compact('movie'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'duration' => 'required|integer',
            'is_showing' => 'required|boolean',
            'release_date' => 'required|date',
            'poster' => 'nullable|image'
        ]);
        $movie = Movie::findOrFail($id);
        //upload lai anh neu co
        if ($request->hasFile('poster')) {
            if ($movie->poster)
                Storage::disk('public')->delete($movie->poster);
            $posterPath = $request->file('poster')->store('posters', 'public');
            $movie->poster = $posterPath;
        }
        //cap nhat cac truong khac
        $movie->title = $request->title;
        $movie->description = $request->description;
        $movie->duration = $request->duration;
        $movie->is_showing = $request->is_showing;
        $movie->release_date = $request->release_date;
        $movie->save();
        return redirect()->route('admin.movies.index')->with('success', 'Cập nhật phim thành công');
    }
    public function destroy($id)
    {
        $movie = Movie::findOrFail($id);
        if ($movie->poster)
            Storage::disk('public')->delete($movie->poster);
        $movie->delete();
        return redirect()->route('admin.movies.index')->with('success', 'Xóa phim thành công');
    }
}
