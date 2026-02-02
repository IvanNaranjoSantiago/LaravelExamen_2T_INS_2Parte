@extends('layouts.app')

@section('title', 'Blog - Todos los posts')

@section('content')
    <div class="posts-list">
        <h1 style="margin-bottom: 2rem; color: #2c3e50;">Todos los Posts</h1>

        @forelse ($posts as $post)
            <div class="post-card">
                <h2>
                    <a href="{{ route('blog.show', $post) }}" style="color: #2c3e50; text-decoration: none;">
                        {{ $post->title }}
                    </a>
                </h2>

                <div class="post-meta">
                    <strong>Autor:</strong> {{ $post->user->name }} |
                    <strong>Publicado:</strong> {{ $post->created_at->format('d/m/Y H:i') }} |
                    <strong>Comentarios:</strong> {{ $post->comments->count() }}
                </div>

                <div class="post-content">
                    {{ Str::limit($post->content, 200) }}
                </div>

                <div>
                    <a href="{{ route('blog.show', $post) }}" class="btn btn-primary">Leer más</a>
                </div>
            </div>
        @empty
            <div class="alert alert-secondary" style="background-color: #d1ecf1; color: #0c5460; border-color: #bee5eb;">
                <p>No hay posts disponibles. ¡Sé el primero en crear uno!</p>
            </div>
        @endforelse

        @if ($posts->hasPages())
            <div class="pagination">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
@endsection
