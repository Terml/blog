<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'title',
        'content',
        'user_id',
        'likes',
        'dislikes',
        'views',
        'user_reactions',
    ];
    protected $casts = [
        'user_reactions' => 'array',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function getUserReaction($userId)
    {
        $reactions = $this->user_reactions ?? [];
        return $reactions[$userId] ?? null;
    }
    public function setUserReaction($userId, $type)
    {
        $reactions = $this->user_reactions ?? [];
        $reactions[$userId] = $type;
        $this->user_reactions = $reactions;
        $this->save();
    }
    public function removeUserReaction($userId)
    {
        $reactions = $this->user_reactions ?? [];
        unset($reactions[$userId]);
        $this->user_reactions = $reactions;
        $this->save();
    }
}
