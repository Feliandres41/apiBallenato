<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tutorial;

class TutorialController extends Controller
{
    public function show($songId) {
    return response()->json(Tutorial::where('song_id', $songId)->firstOrFail());
    }
}
