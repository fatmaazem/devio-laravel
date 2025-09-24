@extends('layout.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">All tags</h1>
    @can('creat',\App\Models\Tag::class)
    <a href="{{ route('tags.create') }}" class="btn btn-primary">+ Add tags </a>
</div>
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
                <th>Name</th>
                <th>posts</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tags as $tag)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $tag->name }}</td>
                <td>
    @foreach($tag->posts as $post)
        <span class="badge bg-info text-success">{{ $post->title }}</span>
    @endforeach
</td>

                <td>
                    @can('view',$tag)
                    <a href="{{ route('tags.edit',$tag->id) }}" class="btn btn-sm btn-warning">Edit</a>
               @endcan
                </td>
          
                <td>
                    <form action="{{route('tags.destroy',$tag->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this post?');">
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
       {{ $tags->links() }}

    </div>
</div>
@endsection
