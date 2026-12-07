<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rekening extends Model
{
    protected $table = 'rekenings';

    protected $fillable = ['nama_bank', 'jenis_pembayaran', 'nomor_rekening', 'pemilik', 'logo', 'status'];
}
