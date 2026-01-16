<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InboxMessage extends Model
{
    protected $guarded = ['id'];

    // Penerima (Yang punya inbox)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Pengirim (Yang ngirim pesan)
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
