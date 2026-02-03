<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    //
    public function index()
    {
        $promotions=Promotion::all();
        return response()->json($promotions);
    }
    public function show($id)
    {
        $promotion=Promotion::findOrFail($id);
        return response()->json($promotion);
    }
}
