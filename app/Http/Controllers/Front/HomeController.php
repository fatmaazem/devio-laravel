<?php

namespace App\Http\Controllers\Front;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Mail\SendMessageEmail;

class HomeController extends Controller
{
     public function index()
    {
        
        
        $post= Post::paginate(12);
         
        return view('front.index',['posts' =>$post]); 
    } 
     public function about()
    {
        
        
       
         
        return view('front.about'); 
    } 
     public function contact()
    {
        
        
       
         
        return view('front.contact'); 
    } 
      public function sendMessage(Request $request)
    {
        
     $request->validate([
'name'=>['required','string','min:3'],
'email'=>['required',' email','min:3'],
'phone' => ['required', 'numeric'],
'message'=>['required','string','max:1500'],

     ]);   
      // dd($request->all());
       Mail::to("hello@erasoft.com")->send(new SendMessageEmail());  
        //return view('front.contact'); 
    } 
}
