<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Named MatchModel (not Match) because `match` is a reserved keyword in PHP.
class MatchModel extends Model
{
    protected $table = 'matches';

    protected $fillable = ['user_one_id', 'user_two_id', 'status'];

    public function userOne()
    {
        return $this->belongsTo(User::class, 'user_one_id');
    }

    public function userTwo()
    {
        return $this->belongsTo(User::class, 'user_two_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'match_id');
    }
}
