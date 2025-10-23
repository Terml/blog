<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $posts = Post::all();
        
        $commentsData = [
            'Отличная статья! Очень полезная информация.',
            'Спасибо за интересные мысли, полностью согласен!',
            'Интересный взгляд на проблему, не думал об этом раньше.',
            'Очень актуальная тема, спасибо за поднятие вопроса.',
            'Согласен с автором, это действительно важно.',
        ];

        foreach ($users as $index => $user) {
            $availablePosts = $posts->where('user_id', '!=', $user->id);
            $randomPost = $availablePosts->random();
            
            Comment::create([
                'text' => $commentsData[$index],
                'user_id' => $user->id,
                'post_id' => $randomPost->id,
            ]);
        }
    }
}
