<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Recording;

class RecordingController extends Controller
{
    public function store(Request $request) {
    $audioPath = $request->file('audio_file')->store('recordings/audio', 'public');
    $videoPath = $request->file('video_file')?->store('recordings/video', 'public');

    $attempt = Recording::where('user_id', $request->user_id)
                        ->where('song_id', $request->song_id)
                        ->count() + 1;

    $recording = Recording::create([
        'user_id'        => $request->user_id,
        'song_id'        => $request->song_id,
        'audio_path'     => $audioPath,
        'video_path'     => $videoPath,
        'attempt_number' => $attempt,
    ]);

    return response()->json($recording, 201);
    }
}
