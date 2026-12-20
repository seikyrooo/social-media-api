<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class CommentsController extends Controller
{
    public function store(Request $request) {

        $user = JWTAuth::parseToken()->authenticate();

        $validator = Validator::make($request->all(), [
            'post_id' => 'required',
            'comment' => 'required|string|max:255'
        ]);

        if (!$validator) {
            return response()->json([
                'success' => false,
                'messages' => $validator->errors()
            ], 400);
        }

        $comment = Comment::create([
            'user_id' => $user->id,
            'post_id' => $request->post_id,
            'comment' => $request->comment,
        ]);

        return response()->json([
                'success' => true,
                'messages' => 'Success Insert New Comment',
                'data' => $comment
            ], 200);
    }
    function destroy($id) {
        $comment = Comment::find($id);

        if (!$comment){
            return response()->json([
                'success' => false,
                'messages' => 'Comment not found'
            ], 400);
        }
        Comment::destroy($id);

        return response()->json([
                'success' => true,
                'messages' => 'Success Deleted Comment ' . $id,
                'data' => $comment
            ], 200);
    }
}
