<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ProgramBantuan extends Model
{
    protected $fillable = [
        'judul',
        'deskripsi',
        'dana_terkumpul',
        'gambar'
    ];
}