@extends('layouts.main')

@section('title', $user->name . "'s Profile")

@section('content')
    <div class="profile-card my-4">
        <div class="card">
            <div class="card-header">
                <h2>{{ $user->name }}</h2>
            </div>
            <div class="card-body">
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Member since:</strong> {{ $user->created_at->format('F j, Y') }}</p>
            </div>
        </div>
    </div>

    <h3 class="mt-4">Posts by {{ $user->name }}</h3>

    @if ($user->posts->count() > 0)
        @foreach ($user->posts as $post)
            <div class="card my-3">
                <div class="card-body">
                    <h5 class="card-title">{{ $post->title }}</h5>
                    <p class="card-text">{{ Str::limit($post->content, 150) }}</p>
                    <a href="{{ route('posts.show', $post) }}" class="btn btn-primary btn-sm">View Post</a>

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
    @else
        <p class="text-muted">No posts yet.</p>
    @endif
@endsection
