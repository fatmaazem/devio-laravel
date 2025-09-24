@extends('layout.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">All Tags</h1>
    <a href="{{ route('ajax-tags.create') }}" class="btn btn-primary">+ Add Tag</a>
</div>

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
                <th>Posts</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ajaxs as $tag)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $tag->name }}</td>
                <td>
                    @foreach($tag->posts as $post)
                        <span class="badge bg-info text-dark">{{ $post->title }}</span>
                    @endforeach
                </td>
                <td>
                    <a href="{{ route('ajax-tags.edit', $tag->id) }}" class="btn btn-sm btn-warning">Edit</a>
                </td>
                <td>
                    <form action="{{ route('ajax-tags.destroy', $tag->id) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this tag?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div>
       {{ $ajaxs->links() }}
    </div>
</div>
@endsection
