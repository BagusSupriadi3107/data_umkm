<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatusUsahaModel extends Model
{
    use HasFactory;
    protected $table = 'statususaha';
    protected $primaryKey = 'su_id';
    public $timestamps = true;

    protected $fillable = [
        'status_usaha',
    ];

    // Relasi ke tabel UMKM
    public function UMKM()
    {
        return $this->hasMany(UmkmModel::class);
    }
}
