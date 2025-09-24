@extends('layout.app')

@section('content')
@can('update_post')
@can('create_post')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">All Posts</h1>
    <a href="{{ url('posts/create') }}" class="btn btn-primary">+ Add Post</a>
</div>
@endcan
@endcan
@if(session()->has('success'))
  <div class="alert alert-success">
    {{ session()->get('success') }}
  </div>
@endif

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover shadow-sm bg-white">
        <thead class="table-primary">
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Description</th>
                <th>Writer</th>
                 <th>Image</th>
                 <th>Tag</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($posts as $post)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $post->title }}</td>
                <td>{{ $post->description }}</td>
                <td>{{ $post->user->name }}</td> 
                <td>

   <img src="{{ $post->imageUrl() }}" alt="Post Image" width="100">


</td>
<td>
    @foreach($post->tags as $tag)
        <span class="badge bg-info text-dark">{{ $tag->name }}</span>
    @endforeach
</td>

                <td>
                    @can('update_post')
                    <a href="{{ url('posts/' . $post->id . '/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                </td>
                @endcan
                <td>
                    <form action="{{ url('posts/' . $post->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this post?');">
                        @method('DELETE')
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div>
       {{ $posts->links() }}

    </div>
</div>
@endsection
