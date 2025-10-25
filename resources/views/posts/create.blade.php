@extends('layouts.app')

@section('title') Create @endsection

@section('hello')

    <style>
      body {
        background: linear-gradient(to right, #000000, #ff0000);
        padding: 30px;
      }
  
      .form-container {
        background-color: #ffffffcc;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        max-width: 600px;
        margin: auto;
      }
  
      .form-label {
        font-weight: bold;
        color: #2980b9;
      }
  
      .btn-summer {
        background-color: #ffcccc;
        color: #34495e;
        border: none;
      }
  
      .btn-summer:hover {
        background-color: #ffb3b3;
      }
    </style>
<form method="POST" action="{{ route('posts.store') }}">
    @csrf
    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" name="title" class="form-control" id="title">
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea name="description" class="form-control" id="description"></textarea>
    </div>

    <div class="mb-3">
        <label for="posted_by" class="form-label">Post Creator</label>
        <select name="posted_by" class="form-control" id="posted_by">
            @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Submit</button>
</form>
@endsection
