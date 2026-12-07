<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Rekening extends Model
{
    protected $table = 'rekenings';

    protected $fillable = [
        'nama_bank',
        'jenis_pembayaran',
        'nomor_rekening',
        'pemilik',
        'logo',
        'status',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}