<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Score;


class RankingController extends Controller
{
    public function index($songId) {
        $ranking = Score::with('user:id,name,avatar_id')
            ->where('song_id', $songId)
            ->orderByDesc('score')
            ->take(20)
            ->get();

        return response()->json($ranking);
    }
}
