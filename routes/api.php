<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    UserController, AvatarController, BiographyController,
    CategoryController, SongController, TutorialController,
    RecordingController, EvaluationController,
    RankingController, AppReviewController
};

Route::post('/users',                       [UserController::class, 'store']);
Route::get('/avatars',                      [AvatarController::class, 'index']);
Route::get('/biography',                    [BiographyController::class, 'index']);
Route::get('/categories',                   [CategoryController::class, 'index']);
Route::get('/categories/{id}/songs',        [SongController::class, 'byCategory']);
Route::get('/songs/{id}',                   [SongController::class, 'show']);
Route::get('/songs/{id}/tutorial',          [TutorialController::class, 'show']);
Route::post('/recordings',                  [RecordingController::class, 'store']);
Route::post('/evaluations',                 [EvaluationController::class, 'evaluate']);
Route::get('/ranking/{song_id}',            [RankingController::class, 'index']);
Route::post('/app-reviews',                 [AppReviewController::class, 'store']);