<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use App\Models\Tag;
class TagController extends Controller
{
     public  function __construct(){
       // Gate::authorize('admin_control');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $tags = Tag::with('posts')->orderBy('id','DESC')->paginate(10);

    return view('tags.index', compact('tags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tags.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'             => ['required','string','min:3'],
        ]);
        Tag::create($data);
        return back()->with('success', 'Data Added successfully'); 
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
       
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $tag = Tag::findOrFail($id);
        return view('tags.edit', compact('tag'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, Tag $tag)
{
    $request->validate([
        'name' => 'required|string|max:255'
    ]);

    $tag->update([
        'name' => $request->name
    ]);

    return redirect()->route('tags.index')->with('success','Tag updated');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $tag = Tag::findOrFail($id);
       $tag->delete();
        return back()->with('success', 'Data delete successfully');
    }
}
