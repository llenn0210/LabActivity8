@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>My Blog Posts</h2>
                <a href="{{ route('blogs.create') }}" class="btn btn-primary">
                    Create New Post
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($blogs->isEmpty())
                <div class="card">
                    <div class="card-body text-center py-5">
                        <h5 class="text-muted">No blog posts yet</h5>
                        <p>Create your first blog post to get started!</p>
                        <a href="{{ route('blogs.create') }}" class="btn btn-primary mt-3">Create Post</a>
                    </div>
                </div>
            @else
                @foreach($blogs as $blog)
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row">
                                @if($blog->image)
                                    <div class="col-md-3">
                                        <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="img-fluid rounded">
                                    </div>
                                    <div class="col-md-9">
                                @else
                                    <div class="col-md-12">
                                @endif
                                        <h5 class="card-title">{{ $blog->title }}</h5>
                                        <p class="card-text">{{ Str::limit($blog->content, 200) }}</p>
                                        <p class="text-muted small">
                                            Posted on {{ $blog->created_at->format('M d, Y') }}
                                        </p>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('blogs.show', $blog) }}" class="btn btn-sm btn-info">View</a>
                                            <a href="{{ route('blogs.edit', $blog) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('blogs.destroy', $blog) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                        onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="d-flex justify-content-center">
                    {{ $blogs->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection