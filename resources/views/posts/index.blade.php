@extends('layout')

@section('title', 'Все посты')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Все посты</h1>
            <a href="{{ route('posts.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                Создать пост
            </a>
        </div>

        @if ($posts->count() > 0)
        <div class="space-y-6">
            @foreach ($posts as $post)
            <div class="bg-white shadow rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer"
                onclick="window.location.href='{{ route('posts.show', $post) }}'">
                <h2 class="text-xl font-semibold text-gray-900 mb-2">
                    {{ $post->title }}
                </h2>
                <p class="text-gray-600 mb-4">{{ Str::limit($post->content, 200) }}</p>
                <div class="flex items-center justify-between">
                    <div class="flex items-center text-sm text-gray-500">
                        <span>Автор: {{ $post->user->login }}</span>
                        <span class="mx-2">•</span>
                        <span>{{ $post->created_at->format('d.m.Y H:i') }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12">
            <h3 class="mt-2 text-sm font-medium text-gray-900">Пока нет постов</h3>
            <p class="mt-1 text-sm text-gray-500">Начните с создания первого поста!</p>
            <div class="mt-6">
                <a href="{{ route('posts.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                    Создать пост
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection