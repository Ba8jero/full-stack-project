@extends('layouts.main')

@section('title', $post->title)

@section('content')
    <div class="post m-5">
        <h1>{{ $post->title }}</h1>
        <p>{{ $post->content }}</p>
        <span class="d-block fw-bold">
            <a href="{{ route('profile.show', $post->user) }}">{{ $post->user->name }}</a>
        </span>
        <span>{{ $post->created_at->format('l jS \o\f F Y h:i:s A') }}</span>
    </div>

    <div class="actions my-3">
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

        <a href="{{ route('posts.index') }}" class="btn btn-primary">Back to Posts</a>
    </div>
@endsection
