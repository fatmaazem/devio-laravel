<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use App\Models\Post;
use Exception;

use App\Models\User;
use Barryvdh\Debugbar\Facades\Debugbar;
use App\Models\Tag;
class PostsController extends Controller
{
    public function index()
{
    $posts = Post::with('user','tags')->orderBy('id','DESC')->paginate(10);
    return view('posts.index', compact('posts'));
}

     public function home()
    {
        try {
    throw new Exception('foobar');
} catch (Exception $e) {
    Debugbar::addThrowable($e);
}
        Debugbar::addMessage("newmessage");
         Debugbar::startMeasure("start render","start finding posts");
        $post= Post::paginate();
         Debugbar::stopMeasure(" render");
        return view('home',['posts' =>$post]); 
    } 
    public function create()
    {
       // Gate::authorize('create_post');
      $users= User::select('id','name')->get();
      $tags=Tag::select('id','name')->get();
        return view('posts.add', compact('users', 'tags'));

    } 
    public function store(Request $request)
    {
        
     $request->validate([
'title'=>['required','string','min:3'],
'description'=>['required','string','max:1500'],
'user_id' => ['required', 'exists:users,id'],
'image'=>['required','image','mimes:jpg,jpeg,png'],

     ]);
      $imagePath = $request->file('image')->store('posts', 'public');
     //dd( $imagePath);
     $post= new Post();
     $post->title =$request->title;
      $post->description =$request->description;
       $post->user_id =$request->user_id;
        $post->image = $imagePath;
       $post->save();
       $post->tags()->sync($request->tags);
       return back()->with('success','post  Added successfuly');
    }
     public function show($id)
    
    {
         $post= Post::findOrFail($id);
       return view('posts.show', ['post' => $post]);
       
    }  
    
    public function edit($id)
    {
        $post= Post::findOrFail($id);
        $users=User::select('id','name')->get();
         $tags=Tag::select('id','name')->get();
       return view('posts.edit', ['post' => $post,'users'=>$users,'tags'=>$tags]);

    } 
     public function update($id, Request $request)
{
    $request->validate([
        'title' => ['required','string','min:3'],
        'description' => ['required','string','max:1500'],
        'user_id' => ['required','exists:users,id'],
    ]);

    $post = Post::findOrFail($id);
    $post->title = $request->title;
    $post->description = $request->description;
    $post->user_id = $request->user_id;
    $post->save();

   if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('posts', 'public');
        $post->image = $imagePath;
    }
    $post->tags()->sync($request->tags);

    return redirect('posts')->with('success','post update successfuly');
}

     public function destroy($id)
    {
$post= Post::findOrFail($id);
$post->delete();
 return back()->with('success','post  delete successfuly');
    } 
}
