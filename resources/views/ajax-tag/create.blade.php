@extends('layout.app')

@section('content')
<div class="col-12">
    <h1 class="my-3 text-center">Create New tags</h1>
</div>

<div class="col-6 mx-auto">
    <form action="{{ route('ajax-tags.store') }}"id="send-data" method="POST" class="form border p-3">
        @csrf

      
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
                   value="{{ old('name') }}"
                  >
        </div>

        
        

    
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </form>
</div>
@endsection
@section('script')

@endsection