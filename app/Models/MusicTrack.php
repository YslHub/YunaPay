<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MusicTrack extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'file_path', 'is_default', 'sort_order'];
}
