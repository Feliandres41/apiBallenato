<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Evaluation;
use App\Models\Score;

class EvaluationController extends Controller
{
    public function evaluate(Request $request) {
        // Aquí se conectará con el servicio de análisis de audio/video
        $precision = 85.5; // valor de ejemplo

        $evaluation = Evaluation::create([
            'user_id'      => $request->user_id,
            'recording_id' => $request->recording_id,
            'song_id'      => $request->song_id,
            'precision'    => $precision,
            'feedback'     => ['general' => 'Muy bien', 'acordes' => 'Acorde 3 incorrecto'],
        ]);

        Score::create([
            'user_id' => $request->user_id,
            'song_id' => $request->song_id,
            'score'   => $precision,
        ]);

        return response()->json($evaluation, 201);
    }
}
