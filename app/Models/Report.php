<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Relasi ke Pelapor
    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    // Relasi ke User yang dilaporkan (Opsional, jika report user)
    public function reportedUser()
    {
        return $this->belongsTo(User::class, 'reported_user_id');
    }

    // Relasi ke Transaksi (Untuk ambil data Toko & Nominal)
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    // Relasi ke Admin (Handler)
    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
