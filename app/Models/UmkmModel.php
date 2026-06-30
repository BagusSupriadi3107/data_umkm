<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UmkmModel extends Model
{
    use HasFactory;
    protected $table = 'umkm';
    protected $primaryKey = 'umkm_id';
    public $timestamps = true;

    protected $fillable = [
        'nama_pemilik',
        'nama_usaha',
        'nik',
        'alamat',
        'kontak',
        'ju_id',
        'su_id',
         
    ];

    // Relasi ke tabel JenisUsaha
    public function jenisusaha()
    {
        return $this->belongsTo(JenisUsahaModel::class, 'ju_id');
    }
    // Relasi ke tabel StatusUsaha
    public function statususaha()
    {
        return $this->belongsTo(StatusUsahaModel::class, 'su_id');
    }
}
