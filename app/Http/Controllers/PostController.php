<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->latest()->get();
        return view('posts.index', compact('posts'));
    }
    public function create()
    {
        return view('posts.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);
        Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'user_id' => Auth::id(),
            'likes' => 0,
            'dislikes' => 0,
            'views' => 0,
        ]);
        return redirect()->route('posts.index')->with('success', 'Пост успешно создан!');
    }

    public function show(Post $post)
    {
        $post->load(['user', 'comments.user']);
        $post->increment('views');
        $userReaction = null;
        if (Auth::check()) {
            $userReaction = $post->getUserReaction(Auth::id());
        }
        return view('posts.show', compact('post', 'userReaction'));
    }

    public function like(Post $post)
    {
        $userId = Auth::id();
        $currentReaction = $post->getUserReaction($userId);

        if ($currentReaction === 'like') {
            $post->removeUserReaction($userId);
            $post->decrement('likes');
            return back()->with('success', 'Лайк убран!');
        } elseif ($currentReaction === 'dislike') {
            $post->setUserReaction($userId, 'like');
            $post->decrement('dislikes');
            $post->increment('likes');
            return back()->with('success', 'Изменено на лайк!');
        } else {
            $post->setUserReaction($userId, 'like');
            $post->increment('likes');
            return back()->with('success', 'Лайк добавлен!');
        }
    }

    public function dislike(Post $post)
    {
        $userId = Auth::id();
        $currentReaction = $post->getUserReaction($userId);

        if ($currentReaction === 'dislike') {
            $post->removeUserReaction($userId);
            $post->decrement('dislikes');
            return back()->with('success', 'Дизлайк убран!');
        } elseif ($currentReaction === 'like') {
            $post->setUserReaction($userId, 'dislike');
            $post->decrement('likes');
            $post->increment('dislikes');
            return back()->with('success', 'Изменено на дизлайк!');
        } else {
            $post->setUserReaction($userId, 'dislike');
            $post->increment('dislikes');
            return back()->with('success', 'Дизлайк добавлен!');
        }
    }

    public function edit(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403, 'У вас нет прав для редактирования этого поста');
        }
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403, 'У вас нет прав для редактирования этого поста');
        }
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);
        $post->update([
            'title' => $request->title,
            'content' => $request->content,
        ]);
        return redirect()->route('posts.index')->with('success', 'Пост успешно обновлен!');
    }
    public function destroy(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403, 'У вас нет прав для удаления этого поста');
        }
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Пост успешно удален!');
    }
}
