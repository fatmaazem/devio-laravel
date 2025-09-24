@extends('layout.app')

@section('content')
<div class="container">
  <div class="row">
    
    <div class="col-12">
      <h1 class="p-3 border text-center my-3">Add POST</h1>
    </div>

    <div class="col-8 mx-auto">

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

      <form action="{{ url('posts') }}" method="POST" class="form" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
          <label for="title" class="form-label">Post Title</label>
          <input type="text" class="form-control" name="title" id="title" value="{{ old('title') }}">
        </div>

        <div class="mb-3">
          <label for="description" class="form-label">Post Description</label>
          <textarea class="form-control" name="description" id="description" rows="5">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
          <label for="user_id" class="form-label">Writer</label>
          <select name="user_id" class="form-control" id="user_id">
            @foreach($users as $user)
              <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                {{ $user->name }}
              </option>
            @endforeach
          </select>
        </div>
<div class="mb-3">
  <label for="tags">Tags</label>
  <select name="tags[]" id="tags" multiple class="form-control">
    @foreach($tags as $tag)
      <option value="{{ $tag->id }}">{{ $tag->name }}</option>
    @endforeach
  </select>
</div>

        <div class="mb-3">
          <label for="image" class="form-label">Post image</label>
          <input type="file" class="form-control" name="image" id="image">
        </div>

        <div class="mb-3">
          <input type="submit" class="btn btn-primary w-100" value="Save">
        </div>
      </form>

    </div>
  </div>
</div>
@endsection
