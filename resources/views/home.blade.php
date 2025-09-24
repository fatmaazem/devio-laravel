@extends('layout.app')
@section('content')
<div class="container">
        <div class="row">
     
      <div class="col-12">
      <h1 class="p-3 bordertext-center my-3">ALL POSTS</h1>
          
    </div>
    <div class="col-12">
      @foreach($posts as $post)
      </div>
      <div class="card">
  <div class="card-header">
   {{$post->user_id}}-  {{$post->created_at->format('Y-m-d')}} 
  </div>
  <div class="card-body">
    <div class="card-image">
      <img src="{{$post->imageUrl()}}" alt="">
    </div>
    <h5 class="card-title"> {{$post->title}}</h5>
    <p class="card-text"> {{$post->description}}</p>
    <a href="{{url('posts/'.$post->id)}}" class="btn btn-primary">Show post</a>
  </div>
          
    </div>
     
</div>
@endforeach
<div>
    {{ $posts->links() }}
</div>
@endsection
