
@extends('layout')

@section('title', 'Create Post')

@section('content')
    <h1>Create New Post</h1>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <label>Post Title:</label>
        <input type="text" name="title" required>

        <br><br>

        <label>Post Content:</label>
        <textarea name="content" required></textarea>

        <br><br>

        <button type="submit">Save Post</button>
    </form>

    <a href="{{ route('posts.index') }}">Back to Posts</a>
@endsection
