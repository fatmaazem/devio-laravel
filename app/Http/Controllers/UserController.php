<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
   // public  function __construct(){
      //  Gate::authorize('admin_control');
    //}
    public function index()
    {
        $users = User::orderBy('id','DESC')->paginate();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'             => ['required','string','min:3'],
            'email'            => ['required','email','unique:users,email'],
            'password'         => ['required','string','min:3'],
            'confirm_password' => ['required','string','min:3','same:password'],
            'type'             => ['required','in:admin,writer']
        ]);

        User::create($data);
        return back()->with('success', 'Data Added successfully');
    }

    public function posts(string $id)
    {
        $user = User::findOrFail($id);
        return view('users.posts', compact('user')); 
    }

    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name'             => ['required','string','min:3'],
            'email'            => ['required','email', Rule::unique('users')->ignore($user->id)],
            'password'         => ['nullable','string','min:3'],
            'confirm_password' => ['nullable','string','min:3','same:password'],
            'type'             => ['required','in:admin,writer']
        ]);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        unset($data['confirm_password']);

        $user->update($data);

        return back()->with('success', 'Data updated successfully');
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return back()->with('success', 'Data delete successfully');
    }
}
