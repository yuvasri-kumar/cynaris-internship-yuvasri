
@extends('layout')

@section('title', 'View Post')

@section('content')
    <h1>Post Details</h1>

    <h2>{{ $post->title }}</h2>

    <p>{{ $post->content }}</p>

    <a href="{{ route('posts.edit', $post->id) }}">Edit Post</a>

    <br><br>

    <a href="{{ route('posts.index') }}">Back to Posts</a>
@endsection
