@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <div class="post-detail">
        <div class="post-card">
            <h1 style="color: #2c3e50; margin-bottom: 1rem;">{{ $post->title }}</h1>

            <div class="post-meta">
                <strong>Autor:</strong> <span style="color: #3498db;">{{ $post->user->name }}</span><br>
                <strong>Publicado:</strong> {{ $post->created_at->format('d/m/Y \a \l\a\s H:i') }}<br>
                <strong>Última actualización:</strong> {{ $post->updated_at->format('d/m/Y \a \l\a\s H:i') }}
            </div>

            <hr style="margin: 1.5rem 0; border: none; border-top: 1px solid #ecf0f1;">

            <div class="post-content" style="font-size: 1.05rem; line-height: 1.8; margin-bottom: 2rem;">
                {!! nl2br(e($post->content)) !!}
            </div>

            <div style="margin-bottom: 1rem;">
                <a href="{{ route('blog.index') }}" class="btn btn-secondary">Volver al blog</a>
            </div>
        </div>

        <!-- Sección de comentarios -->
        <div class="post-card comments-section">
            <h2 style="color: #2c3e50; margin-bottom: 1.5rem;">
                Comentarios ({{ $post->comments->count() }})
            </h2>

            @forelse ($post->comments as $comment)
                <div class="comment">
                    <div class="comment-author">{{ $comment->user->name }}</div>
                    <div class="comment-date">{{ $comment->created_at->format('d/m/Y \a \l\a\s H:i') }}</div>
                    <div class="comment-content" style="color: #555;">
                        {{ $comment->content }}
                    </div>
                </div>
            @empty
                <div style="background-color: #f0f0f0; padding: 1rem; border-radius: 4px; text-align: center; color: #7f8c8d;">
                    <p>No hay comentarios aún. ¡Sé el primero en comentar!</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
