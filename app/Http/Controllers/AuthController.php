<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $user = User::create($request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]));

        return $this->withToken($user, Auth::login($user));
    }

    public function login(Request $request)
    {
        $token = Auth::attempt($request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]));

        abort_unless($token, 401, 'Wrong email or password.');

        return $this->withToken($request->user(), $token);
    }

    public function logout()
    {
        Auth::logout();

        return response()->noContent();
    }

    private function withToken(User $user, string $token)
    {
        return UserResource::make($user)->additional(['token' => $token]);
    }
}
