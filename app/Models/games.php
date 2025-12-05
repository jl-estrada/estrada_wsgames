<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use phpDocumentor\Reflection\Types\This;
use Illuminate\Database\Eloquent\SoftDeletes;

class games extends Model
{
    use SoftDeletes;
    public function getRouteKeyName()
    {
        return 'slug';
    }
    public function author()
    {
        return $this->belongsTo(User::class);
    }
    public function scores()
    {
        return $this->hasMany(Score::class,'game_id');
    }
    public function topScores()
    {
        return $this->scores()->orderByDesc('score')->limit(10);
    }
}
