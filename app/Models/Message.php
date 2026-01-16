<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'conversation_id',
        'sender_id',
        'body',
        'attachment',
        'is_read',
        'is_system',
        'is_edited',
        'is_revoked',
        'deleted_for_users',
        'product_id',
        'transaction_id',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'is_edited' => 'boolean',
        'is_revoked' => 'boolean',
        'is_system' => 'boolean', // <--- TAMBAHKAN INI
        'deleted_for_users' => 'array',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
