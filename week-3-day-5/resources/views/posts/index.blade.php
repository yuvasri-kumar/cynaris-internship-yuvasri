
@extends('layouts.app')

@section('title', 'All Blog Posts')

@section('content')

    <div class="card">
        <h1>All Blog Posts</h1>
        <p>Read and manage your blog posts here.</p>

        <a href="{{ route('posts.create') }}" class="btn">
            + Create New Post
        </a>
    </div>

    @forelse($posts as $post)

        <div class="card">
            <h2>{{ $post->title }}</h2>

            <p><strong>Author:</strong> {{ $post->author }}</p>

            <p class="post-content">
                {{ Str::limit($post->content, 150) }}
            </p>

            <a href="{{ route('posts.show', $post) }}" class="btn">
                Read More
            </a>

            <a href="{{ route('posts.edit', $post) }}" class="btn btn-edit">
                Edit
            </a>

            <form action="{{ route('posts.destroy', $post) }}"
                  method="POST"
                  style="display:inline;">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger"
                        onclick="return confirm('Are you sure you want to delete this post?')">
                    Delete
                </button>
            </form>
        </div>

    @empty

        <div class="card">
            <p>No blog posts available yet. Create your first post!</p>
        </div>

    @endforelse

    <div class="card">
        {{ $posts->links() }}
    </div>

@endsection
