@extends('layouts.app')
@section('title')edit @endsection
@section('hello')
  <style>
    body {
      background: linear-gradient(to right, #00eeff, #2200ff);
      padding: 30px;
    }

    .form-container {
      background-color: #00eeff9c;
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
</head>
<body>

  <div class="form-container">
    <h2 class="text-center mb-4" style="color: #ff6b81;">Create a New Post</h2>

    <form method="POST" action="{{route('posts.update',$post->id)}}">
      @csrf
      @method('PUT')

      <!-- Title -->
      <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-control" value="{{$post->title}}" id="title" name="title" placeholder="Enter post title">
      </div>

      <!-- Description -->
      <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="4" placeholder="Write something...">{{$post->description}}</textarea>
      </div>

      <!-- Post Creator -->
      <div class="mb-4">
        <label for="creator" class="form-label">Post Creator</label>
        <select name="posted_by" value="{{ $post->post_creator }}" class="form-control" id="posted_by">
          @foreach($users as $user)
          <option value="{{$user->id}}">{{$user->name}}</option>
        
    
          @endforeach
      </select>
      </div>

      <!-- Submit Button -->
      <button type="submit" class="btn btn-summer w-100 " >Update</button>
    </form>
  </div>
  @endsection