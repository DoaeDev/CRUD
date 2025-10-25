<?php
namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\PostInc;
use App\Models\User;

class TestController extends Controller
{
    public function index(){


$postsFromDB = Post::all();  
return view('posts.index', ['posts' => $postsFromDB]);
    }
    public function show (  Post $post)
    {
     // $singlePostFromDB = post :: find($postId);
    
     return view('posts.show', ['post' => $post]);
    }
    
    public function create (){

        $users = User::all(); 

        return view('posts.create' ,['users'=>$users]);
    }
    public function store(){
       $title=request()->title;
       $description=request()->description;
       $posted_by=request()->posted_by;

       $post =new Post;

       $post ->title=$title;
       $post ->description = $description;
       $post->user_id = $posted_by; 

     
       $post ->save();

      return to_route('posts.index')  ;
    }
    
    public function edit(Post $post){

$user=User::all();




        return view('posts.edit',['users'=>$user , 'post'=>$post]);
    }


    public function update($postId) {
        $title = request()->title;
        $description = request()->description;
        $posted_by = request()->posted_by;
    
        $singlePostFromDB = Post::findOrFail($postId);
     
    
        $singlePostFromDB->title = $title;
        $singlePostFromDB->description = $description;
        $singlePostFromDB->posted_by = $posted_by;
        $singlePostFromDB->save();
    
        return to_route('posts.show', $postId);
    }
    
   
    public function destroy ($postId) {
        $post = Post :: find($postId);
        $post ->delete();
       return to_route('posts.index')  ;
    }


    
}

