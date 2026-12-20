<?php

namespace App\Http\Controllers;

use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    private const RULES = [
        'content' => 'required|string|max:255',
        'image_url' => 'nullable|string|url:http,https|max:255',
    ];

    public function index()
    {
        $posts = Post::latest('id')->paginate(20);
        $this->loadDetails($posts->getCollection());

        return PostResource::collection($posts);
    }

    public function store(Request $request)
    {
        $post = $request->user()->posts()->create($request->validate(self::RULES));

        return PostResource::make($this->loadDetails($post));
    }

    public function show(Post $post)
    {
        return PostResource::make($this->loadDetails($post)->load('comments.user'));
    }

    public function update(Request $request, Post $post)
    {
        Gate::authorize('update', $post);

        $post->update($request->validate(self::RULES));

        return PostResource::make($this->loadDetails($post));
    }

    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);

        $post->delete();

        return response()->noContent();
    }

    /** Loads the author, the counts, and whether the logged-in user likes the post. */
    private function loadDetails(Post|Collection $posts): Post|Collection
    {
        return $posts->load('user')
            ->loadCount(['comments', 'likes'])
            ->loadExists(['likes as liked' => fn ($likes) => $likes->whereKey(Auth::id())]);
    }
}
