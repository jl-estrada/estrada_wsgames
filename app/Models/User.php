<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getRouteKeyName()
    {
        return 'username';
    }

    //developed games by users
    public function games()
    {
        return $this->hasMany(games::class, 'author_id');
    }

    //scores achieved by user
    public function scores()
    {
        return $this->hasMany(Score::class);
    }

    //Games played by users
    public function playedGames()
    {
        //need junction table name if not following convention in database
        return $this->belongsToMany(games::class,'scores','user_id','game_id')->distinct()
        ->withPivot('id','score','timestamp')
        ->whereIn('scores.id',function($query){
            $query->selectRaw('MAX(id)')
                    ->from('scores')
                    ->where('user_id', $this->id)
                    ->groupBy('game_id');
        });
    }
}

class Users extends Model
{
    //no created at and updated_at timestamps
}