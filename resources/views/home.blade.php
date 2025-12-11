@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Dashboard</div>
                <div class="card-body">
                    <h4>Welcome, {{ Auth::user()->name }}!</h4>
                    <p>You have {{ Auth::user()->blogs()->count() }} blog post(s).</p>
                    <a href="{{ route('blogs.index') }}" class="btn btn-primary">View My Blogs</a>
                    <a href="{{ route('blogs.create') }}" class="btn btn-success">Create New Post</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection