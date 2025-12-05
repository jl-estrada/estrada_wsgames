<?php

namespace App\Http\Controllers;
use App\Models\games;

use Illuminate\Http\Request;

class GamesController extends Controller
{
    public function index(Request $request){
        $search = $request->input('search');
        $games = games::when($search,function($query,$search){
            $query->where('title','LIKE','%'.$search.'%')
                  ->orWhere('description','LIKE','%'.$search.'%');
        })
            ->paginate(10)->withQueryString();
        return view('admin.games.index',compact('games'));
    }
    public function show(games $game){
        return view('admin.games.show',compact('game'));
    }
    public function destroy(games $game){
        $game->delete();
        return redirect()->route('admin.games.index')->with('success','Game deleted successfully.');
    }
}