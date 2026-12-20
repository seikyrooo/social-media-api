<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class PostsController extends Controller
{
    function index(){
        $posts = Post::with(['user', 'comments', 'likes'])->get();

        return response()->json([
            'success' => 'true',
            'data' => $posts
        ], 200);
    }

    function store(Request $request) {

        $user = JWTAuth::parseToken()->authenticate();

        $validator = Validator::make($request->all(), [
            'content' => 'required|string|max:255',
            'image_url' => 'nullable',
        ]);
        if (!$validator) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 400);
        }
        $post = Post::create([
            'user_id' => $user->id,
            'content' => $request->content,
            'image_url' => $request->image_url
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Success created new post',
            'data' => $post
        ], 201);
    }

    function show($id) {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found'
            ], 400);
        }

        return response()->json([
            'success' => true,
            'data' => $post
        ], 200);
    }

    function update(Request $request, $id) {
        $validator = Validator::make($request->all(), [
            'content' => 'required|string|max:255',
            'image_url' => 'nullable',
        ]);

        if (!$validator){
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 400);
        }

        $post = Post::find($id);
        $post->content = $request->content;
        $post->image_url = $request->image_url;

        $post->save();

        return response()->json([
            'success' => true,
            'message' => 'Success Update Post',
            'data' => $post
        ], 200);
    }

    public function destroy($id) {
        $post = Post::find($id);
        Post::destroy($id);

        return response()->json([
            'success' => true,
            'message' => 'Success Deleted Post',
            'data' => $post
        ], 200);
    }
}
