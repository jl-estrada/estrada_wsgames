<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    public function User()
    {
        return $this->belongsTo(User::class);
    }
    public function Game()
    {
        return $this->belongsTo(games::class);
    }
}