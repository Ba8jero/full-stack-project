@extends('layouts.main')

@section('content')
    <a href="{{ route('posts.create') }}" class="btn btn-primary mt-3">Create New Post</a>

    <div class="posts-card my-3">
        @foreach ($posts as $post)
            <div class="card my-3">
                <div class="card-header">
                    <a href="{{ route('profile.show', $post->user) }}">{{ $post->user->name }}</a>
                </div>
                <div class="card-body">
                    <h5 class="card-title">{{ $post->title }}</h5>
                    <p class="card-text">{{ Str::limit($post->content, 100) }}</p>
                    <a href="{{ route('posts.show', $post) }}" class="btn btn-primary">Show Full Post</a>

                    @can('update', $post)
                        <a href="{{ route('posts.edit', $post) }}" class="btn btn-success btn-sm">Edit</a>
                    @endcan

                    @can('delete', $post)
                        <form class="d-inline" action="{{ route('posts.destroy', $post) }}" method="POST">
                            @method('DELETE')
                            @csrf
                            <button onclick="return confirm('Are you sure?')" type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    @endcan
                </div>
            </div>
        @endforeach
    </div>
@endsection
