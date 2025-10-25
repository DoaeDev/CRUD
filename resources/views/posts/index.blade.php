
    @extends('layouts.app')
    @section('title')index @endsection
    @section('hello') 
  
    <style>
      body {
        background: linear-gradient(to right, #33ff00, #eeff00);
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
  </head>
  <body>
      <div class="m-3">
        
        <div class="text-center">
            <a href="{{route('posts.create')}}" class="btn btn-success">Create Post</a>
        </div>
        <table class="table">
            <thead>
              <tr>
                <th scope="col">#</th>
                <th scope="col">Title</th>
                <th scope="col">Post By</th>
                <th scope="col">Create At</th>
                <th scope="col">Action</th>
              </tr>
            </thead>
            <tbody>
               
                @foreach($posts as $post)
     
                <th scope="row">{{$post->id}}</th>
                <td>{{$post->title}}</td>
                <td>{{$post->user->name}}</td>
                <td>{{$post->created_at->addDays(220)}}</td>
                <td>
                
                    <a href="/posts/{{$post ->id}}" class="btn btn-info">View</a>
                  
                
                    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-primary">Edit</a>

                    <form style="display:inline;" method="POST" action="{{ route('posts.destroy', $post->id) }}">
  
                      @csrf
                      @method('DELETE')

                    <button type= "submit" class="btn btn-danger">Delet</button>
                    </form>
                </td>
              </tr>
       
              @endforeach
            </tbody>
          </table>
          @endsection
    