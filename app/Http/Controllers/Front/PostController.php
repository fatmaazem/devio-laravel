<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
class PostController extends Controller
{
     public function search(Request $request)
   

    {
        
     $q=$request->q;
     $posts=Post::where('description','LIKE','%'.$q.'%')->paginate(6)->withQueryString();
     return view('front.index',['posts'=>$posts])  ; 
    }  
}
