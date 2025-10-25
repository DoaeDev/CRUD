@extends('layouts.app')
@section('title')show @endsection
@section('hello')

<style>
  body {
    background: linear-gradient(to right, #0dff00, #ddff00);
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
    background-color: #f0a6a6;
  }
</style>
</head>
<body>
      <div class="card mt-4">
            <div class="card">
                <div class="card-header">
                 Post Info
                </div>
                <div class="card-body">
                  <h5 class="card-title">{{$post ->title}}</h5>
                  <p class="card-text">{{$post ->description}}</p>
                </div>
              </div>
        </div>

       <div class="card mt-4">
  <div class="card-header">
    Post Creators Info
  </div>
  <div class="card-body">
    <h5 class="card-title">{{$post->user->name}}</h5>
    <p class="card-text">{{$post->user->email}}</p>
    <p  class="card-text"> {{$post->user->created_at}}</p>
  </div>
  @endsection
