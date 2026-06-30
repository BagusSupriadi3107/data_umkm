<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisUsahaModel extends Model
{
    use HasFactory;
    protected $table = 'jenisusaha';
    protected $primaryKey = 'ju_id';
    public $timestamps = true;

    protected $fillable = [
        'jenis_usaha',
    ];

    // Relasi ke tabel UMKM
    public function UMKM()
    {
        return $this->hasMany(UmkmModel::class);
    }
}
