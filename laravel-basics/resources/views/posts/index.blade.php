
@extends('layout')

@section('title', 'All Posts')

@section('content')
    <h1>All Posts</h1>

    <a href="{{ route('posts.create') }}">Create New Post</a>

    @forelse($posts as $post)
        <div>
            <h2>{{ $post->title }}</h2>
            <p>{{ $post->content }}</p>

            <a href="{{ route('posts.show', $post->id) }}">View</a>
            <a href="{{ route('posts.edit', $post->id) }}">Edit</a>

            <form action="{{ route('posts.destroy', $post->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </div>
    @empty
        <p>No posts available.</p>
    @endforelse
@endsection
