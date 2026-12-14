
@extends('layouts.app')

@section('title', 'Create New Post')

@section('content')

    <div class="card">
        <h1>Create New Blog Post</h1>

        <form action="{{ route('posts.store') }}" method="POST">
            @csrf

            <label for="title">Post Title</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title') }}"
                placeholder="Enter post title"
            >

            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="author">Author Name</label>
            <input
                type="text"
                id="author"
                name="author"
                value="{{ old('author') }}"
                placeholder="Enter author name"
            >

            @error('author')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="content">Post Content</label>
            <textarea
                id="content"
                name="content"
                rows="8"
                placeholder="Write your blog content"
            >{{ old('content') }}</textarea>

            @error('content')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit" class="btn">Publish Post</button>

            <a href="{{ route('posts.index') }}" class="btn btn-edit">
                Cancel
            </a>
        </form>
    </div>

@endsection
