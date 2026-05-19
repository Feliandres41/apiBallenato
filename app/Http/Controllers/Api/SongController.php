<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Song;

class SongController extends Controller
{
    public function byCategory($categoryId) {
    return response()->json(Song::where('category_id', $categoryId)->get());
    }

    public function show($id) {
        return response()->json(Song::with('category')->findOrFail($id));
    }
}
