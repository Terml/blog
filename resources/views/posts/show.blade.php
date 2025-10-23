@extends('layout')

@section('title', $post->title)

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">

        <article class="bg-white shadow rounded-lg p-8">
            <header class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $post->title }}</h1>
                <div class="flex items-center text-sm text-gray-500 mb-4">
                    <span>Автор: {{ $post->user->login }}</span>
                    <span class="mx-2">•</span>
                    <span>{{ $post->created_at->format('d.m.Y H:i') }}</span>
                    @if ($post->updated_at != $post->created_at)
                    <span class="mx-2">•</span>
                    <span>Обновлено: {{ $post->updated_at->format('d.m.Y H:i') }}</span>
                    @endif
                </div>
            </header>

            <div class="prose max-w-none">
                <div class="text-gray-800 leading-relaxed whitespace-pre-wrap">{{ $post->content }}</div>
            </div>

            <div class="mt-6 pt-6 border-t border-gray-200">
                <div class="flex items-center space-x-4">
                    <form method="POST" action="{{ route('posts.like', $post) }}" class="inline">
                        @csrf
                        <button type="submit" class="flex items-center space-x-2 {{ $userReaction === 'like' ? 'text-green-800 bg-green-100' : 'text-green-600 hover:text-green-800' }} px-3 py-2 rounded-md transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.834a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 01-1-1H8a1 1 0 00-1 1v6.333z" />
                            </svg>
                            <span>{{ $post->likes ?? 0 }}</span>
                        </button>
                    </form>

                    <form method="POST" action="{{ route('posts.dislike', $post) }}" class="inline">
                        @csrf
                        <button type="submit" class="flex items-center space-x-2 {{ $userReaction === 'dislike' ? 'text-red-800 bg-red-100' : 'text-red-600 hover:text-red-800' }} px-3 py-2 rounded-md transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M18 9.5a1.5 1.5 0 11-3 0v-6a1.5 1.5 0 013 0v6zM14 9.667v-5.834a2 2 0 00-1.106-1.79l-.05-.025A4 4 0 0011.057 2H5.64a2 2 0 00-1.962 1.608l-1.2 6A2 2 0 004.44 12H8v4a2 2 0 002 2 1 1 0 001 1h1a1 1 0 001-1v-6.333z" />
                            </svg>
                            <span>{{ $post->dislikes ?? 0 }}</span>
                        </button>
                    </form>

                    <div class="flex items-center space-x-2 text-gray-600 px-3 py-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $post->views ?? 0 }}</span>
                    </div>
                </div>
            </div>

            @if (Auth::id() === $post->user_id)
            <div class="mt-8 pt-6 border-t border-gray-200">
                <div class="flex space-x-4">
                    <a href="{{ route('posts.edit', $post) }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                        Редактировать
                    </a>
                    <form method="POST" action="{{ route('posts.destroy', $post) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium"
                            onclick="return confirm('Вы уверены, что хотите удалить этот пост?')">
                            Удалить
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </article>
        <div class="mt-8 bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Комментарии</h3>
            <form method="POST" action="{{ route('comments.store') }}" class="mb-6">
                @csrf
                <input type="hidden" name="post_id" value="{{ $post->id }}">
                <div>
                    <textarea name="text"
                        rows="3"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Напишите комментарий..."></textarea>
                </div>
                <div class="mt-2">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                        Добавить комментарий
                    </button>
                </div>
            </form>
            @if ($post->comments->count() > 0)
            <div class="space-y-4">
                @foreach ($post->comments as $comment)
                <div class="border-l-4 border-blue-200 pl-4">
                    <div class="flex items-center text-sm text-gray-500 mb-1">
                        <span>{{ $comment->user->login }}</span>
                        <span class="mx-2">•</span>
                        <span>{{ $comment->created_at->format('d.m.Y H:i') }}</span>
                    </div>
                    <p class="text-gray-800">{{ $comment->text }}</p>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-gray-500 text-center py-4">Пока нет комментариев</p>
            @endif
        </div>
    </div>
</div>
@endsection