
@extends('layouts.app')

@section('title', $post->title)

@section('content')

    <div class="card">
        <h1>{{ $post->title }}</h1>

        <p><strong>Author:</strong> {{ $post->author }}</p>

        <p>
            <strong>Published:</strong>
            {{ $post->created_at->format('d M Y') }}
        </p>

        <hr>

        <div class="post-content">
            {{ $post->content }}
        </div>

        <a href="{{ route('posts.edit', $post) }}" class="btn btn-edit">
            Edit Post
        </a>

        <a href="{{ route('posts.index') }}" class="btn">
            Back to Posts
        </a>
    </div>

@endsection
