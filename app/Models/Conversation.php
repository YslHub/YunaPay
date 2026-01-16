<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Conversation extends Model
{
    protected $guarded = ['id'];

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    // Helper untuk mengambil lawan bicara
    public function getOpponentAttribute()
    {
        if ($this->user_one_id == Auth::id()) {
            return User::find($this->user_two_id);
        }
        return User::find($this->user_one_id);
    }
}
