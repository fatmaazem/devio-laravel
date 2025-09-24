@extends('layout.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">All users</h1>
    <a href="{{ route('users.create') }}" class="btn btn-primary">+ Add users </a>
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
                <th>Email</th>
                <th>Type</th>
                <th>Posts</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->type  }}</td> 
                <td>
                    <a href="{{ route('users.edit',$user->id) }}" class="btn btn-sm btn-warning">Edit</a>
                </td>
                <td>
                    <a href="{{ route('users.posts',$user->id) }}" class="btn btn-sm btn-info">show</a>
                </td>
                <td>
                    <form action="{{route('users.destroy',$user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this post?');">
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
       {{ $users->links() }}

    </div>
</div>
@endsection
