<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request){
        $search = $request->input('search');
        $users = User::when($search,function($query,$search){
            $query->where('username','LIKE','%'.$search.'%')
                  ->orWhere('email','LIKE','%'.$search.'%');
        })
        
        ->paginate(10)->withQueryString();
        
        return view('admin.users.index',compact('users'));
    }
    public function show(User $user){
        return view('admin.users.show',compact('user'));
    }
    public function block(User $user, Request $request)
    {
        $request->validate(
            ['block_reason' => 'required|string|max:255'
        ]);

        $user->is_blocked = true;
        $user->block_reason = $request->input('block_reason');
        $user->save();

        return redirect()->back()->with('success','User Blocked Successfully.');
    }
    public function unblock(User $user)
    {
        $user->is_blocked = false;
        $user->block_reason = null;
        $user->save();

        return redirect()->back()->with('success','User Unblocked Successfully.');
    }
}
