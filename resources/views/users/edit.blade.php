@extends('layout.app')

@section('content')
<div class="col-12">
    <h1 class="my-3 text-center">Update User</h1>
</div>

<div class="col-6 mx-auto">
    <form action="{{ route('users.update',$user->id) }}" method="POST" class="form border p-3">
        @csrf
        @method('PUT') 

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-3">
            <label for="name">Name</label>
            <input type="text"
                   name="name"
                   id="name"
                   class="form-control"
                   value="{{ old('name', $user->name) }}">
        </div>

        <div class="mb-3">
            <label for="email">Email</label>
            <input type="email"
                   name="email"
                   id="email"
                   class="form-control"
                   value="{{ old('email', $user->email) }}">
        </div>

        <div class="mb-3">
            <label for="password">Password</label>
            <input type="password"
                   name="password"
                   id="password"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label for="confirm_password">Confirm Password</label>
            <input type="password"
                   name="confirm_password"
                   id="confirm_password"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label for="type">Type</label>
            <select name="type" id="type" class="form-control">
                <option value="">Select Type</option>
                <option value="admin"  {{ old('type',$user->type)=='admin' ? 'selected' : '' }}>Admin</option>
                <option value="writer" {{ old('type',$user->type)=='writer' ? 'selected' : '' }}>Writer</option>
            </select>
        </div>

        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </form>
</div>
@endsection
