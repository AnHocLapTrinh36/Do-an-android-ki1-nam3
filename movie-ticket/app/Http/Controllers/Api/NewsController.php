<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    //
    public function index()
    {
        $newsList=News::all();
        return response()->json($newsList);
    }
    public function show($id)
    {
        $newsList=News::findOrFail($id);
        return response()->json($newsList);
    }
}
