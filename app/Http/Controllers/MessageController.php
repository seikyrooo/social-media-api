<?php

namespace App\Http\Controllers;

use App\Http\Resources\MessageResource;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MessageController extends Controller
{
    /** The conversation between the logged-in user and $user, newest first. */
    public function index(Request $request, User $user)
    {
        return MessageResource::collection(
            Message::between($request->user(), $user)->latest('id')->paginate(50)
        );
    }

    public function store(Request $request, User $user)
    {
        $data = $request->validate(['message' => 'required|string|max:255']);

        return MessageResource::make(Message::create($data + [
            'sender_id' => $request->user()->id,
            'receiver_id' => $user->id,
        ]));
    }

    public function show(Message $message)
    {
        Gate::authorize('view', $message);

        return MessageResource::make($message);
    }

    public function destroy(Message $message)
    {
        Gate::authorize('delete', $message);

        $message->delete();

        return response()->noContent();
    }
}
