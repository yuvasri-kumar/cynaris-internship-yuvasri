
@extends('layout')

@section('title', 'Edit Post')

@section('content')
    <h1>Edit Post</h1>

    <form action="{{ route('posts.update', $post->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Post Title:</label>
        <input type="text" name="title" value="{{ $post->title }}" required>

        <br><br>

        <label>Post Content:</label>
        <textarea name="content" required>{{ $post->content }}</textarea>

        <br><br>

        <button type="submit">Update Post</button>
    </form>

    <a href="{{ route('posts.index') }}">Back to Posts</a>
@endsection
