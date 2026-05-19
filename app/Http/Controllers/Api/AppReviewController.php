<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AppReview;

class AppReviewController extends Controller
{
    public function store(Request $request) {
        $review = AppReview::create($request->only(
            'rating', 'was_useful', 'would_recommend', 'comment'
        ));
        return response()->json($review, 201);
    }
}
