@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Blog Post</span>
                    <a href="{{ route('blogs.index') }}" class="btn btn-sm btn-secondary">Back to List</a>
                </div>
                <div class="card-body">
                    <h2 class="mb-4">{{ $blog->title }}</h2>
                    
                    @if($blog->image)
                        <div class="mb-4">
                            <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="img-fluid rounded">
                        </div>
                    @endif
                    
                    <p class="text-muted small mb-4">
                        Posted on {{ $blog->created_at->format('F d, Y \a\t h:i A') }}
                        @if($blog->updated_at != $blog->created_at)
                            | Updated on {{ $blog->updated_at->format('F d, Y \a\t h:i A') }}
                        @endif
                    </p>
                    <div class="blog-content">
                        {!! nl2br(e($blog->content)) !!}
                    </div>
                    <hr class="my-4">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('blogs.edit', $blog) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('blogs.destroy', $blog) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" 
                                    onclick="return confirm('Are you sure you want to delete this post?')">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection