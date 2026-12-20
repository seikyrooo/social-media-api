<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends Model
{
    use SoftDeletes;

    protected $fillable = ['sender_id', 'receiver_id', 'message'];

    #[Scope]
    protected function between(Builder $query, User $a, User $b): void
    {
        $query->where(['sender_id' => $a->id, 'receiver_id' => $b->id])
            ->orWhere(fn ($query) => $query->where(['sender_id' => $b->id, 'receiver_id' => $a->id]));
    }
}
