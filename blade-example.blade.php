{{-- This is an example of what a Blade template would look like --}}
{{-- In a real Laravel app, this would be in resources/views/ --}}

{{-- layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel App')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">Laravel Blog</a>
            <div class="navbar-nav">
                <a class="nav-link" href="/">Home</a>
                <a class="nav-link" href="/posts">Posts</a>
                <a class="nav-link" href="/users">Users</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        {{-- Display success messages --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Display error messages --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

{{-- posts/index.blade.php --}}
@extends('layouts.app')

@section('title', 'All Posts')

@section('content')
<div class="row">
    <div class="col-md-8">
        <h1>Blog Posts</h1>
        
        @forelse($posts as $post)
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">
                        <a href="/posts/{{ $post->id }}">{{ $post->title }}</a>
                    </h5>
                    <p class="card-text">{{ $post->excerpt }}</p>
                    <p class="card-text">
                        <small class="text-muted">
                            By {{ $post->user->name }} on {{ $post->created_at->format('M d, Y') }}
                        </small>
                    </p>
                </div>
            </div>
        @empty
            <p>No posts found.</p>
        @endforelse
        
        {{ $posts->links() }}
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Categories</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    @foreach($categories as $category)
                        <li><a href="/categories/{{ $category->id }}">{{ $category->name }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

{{-- posts/show.blade.php --}}
@extends('layouts.app')

@section('title', $post->title)

@section('content')
<article>
    <h1>{{ $post->title }}</h1>
    
    <p class="text-muted">
        By {{ $post->user->name }} on {{ $post->created_at->format('F d, Y') }}
    </p>
    
    <div class="content">
        {!! nl2br(e($post->content)) !!}
    </div>
    
    <div class="mt-4">
        <h5>Comments</h5>
        
        @forelse($post->comments as $comment)
            <div class="card mb-2">
                <div class="card-body">
                    <p>{{ $comment->content }}</p>
                    <small class="text-muted">
                        By {{ $comment->user->name }} on {{ $comment->created_at->format('M d, Y H:i') }}
                    </small>
                </div>
            </div>
        @empty
            <p>No comments yet.</p>
        @endforelse
        
        <form method="POST" action="/posts/{{ $post->id }}/comments" class="mt-3">
            @csrf
            <div class="mb-3">
                <label for="content" class="form-label">Add a comment</label>
                <textarea name="content" id="content" class="form-control" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</article>
@endsection

{{-- users/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Create User')

@section('content')
<h1>Create New User</h1>

<form method="POST" action="/users">
    @csrf
    
    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
               value="{{ old('name') }}" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" 
               value="{{ old('email') }}" required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" 
               required>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="mb-3">
        <label for="password_confirmation" class="form-label">Confirm Password</label>
        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
    </div>
    
    <button type="submit" class="btn btn-primary">Create User</button>
    <a href="/users" class="btn btn-secondary">Cancel</a>
</form>
@endsection

{{-- components/alert.blade.php --}}
<div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
    {{ $message }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>

{{-- Usage: <x-alert type="success" message="Operation completed!" /> --}}

{{-- components/card.blade.php --}}
<div class="card">
    @if($title)
        <div class="card-header">
            <h5>{{ $title }}</h5>
        </div>
    @endif
    
    <div class="card-body">
        {{ $slot }}
    </div>
    
    @if($footer)
        <div class="card-footer">
            {{ $footer }}
        </div>
    @endif
</div>

{{-- Usage: 
<x-card title="Card Title">
    Card content here
    <x-slot name="footer">
        <button class="btn btn-primary">Action</button>
    </x-slot>
</x-card>
--}}