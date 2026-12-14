
@extends('layouts.app')

@section('title', 'Edit Blog Post')

@section('content')

    <div class="card">
        <h1>Edit Blog Post</h1>

        <form action="{{ route('posts.update', $post) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="title">Post Title</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $post->title) }}"
            >

            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="author">Author Name</label>
            <input
                type="text"
                id="author"
                name="author"
                value="{{ old('author', $post->author) }}"
            >

            @error('author')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="content">Post Content</label>
            <textarea
                id="content"
                name="content"
                rows="8"
            >{{ old('content', $post->content) }}</textarea>

            @error('content')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit" class="btn">Update Post</button>

            <a href="{{ route('posts.index') }}" class="btn btn-edit">
                Cancel
            </a>
        </form>
    </div>

@endsection
