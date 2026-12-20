<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use MessageFormatter;
use Tymon\JWTAuth\Facades\JWTAuth;

class MessagesController extends Controller
{
    public function store(Request $request) {
        $user = JWTAuth::parseToken()->authenticate();
        $validator = Validator::make($request->all(), [
            'receiver_id' => 'required',
            'message' => 'required|max:255|string',
        ]);

        if ($validator->fails()){
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 400);
        }

        $message = Message::create([
            'sender_id' => $user->id,
            'receiver_id' => $request->receiver_id,
            'message' => $request->message
        ]);

        return response()->json([
            'success' => true,
            'data' => $message
        ]);
    }
    public function show($id) {
        $message = Message::find($id);

        if (!$message) {
            return response()->json([
                'success' => false,
                'message' => 'Message not found.'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $message
        ]);
    }

    public function getMessages($user_id) {

        $messages = Message::where('receiver_id', $user_id)->get();

        if (!$messages) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $messages
        ]);
    }

    public function destroy($id) {
        $message = Message::find($id);

        if (!$message) {
            return response()->json([
                'success' => false,
                'message' => 'Message not found.'
            ]);
        }

        Message::destroy($id);

        return response()->json([
            'success' => true,
            'data' => $message
        ]);
    }
}
