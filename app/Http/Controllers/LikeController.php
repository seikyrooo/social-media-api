<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $post->likes()->syncWithoutDetaching($request->user());

        return response()->noContent();
    }

    public function destroy(Request $request, Post $post)
    {
        $post->likes()->detach($request->user());

        return response()->noContent();
    }
}
