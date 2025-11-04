<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\{Tiket, DonationTime};
class Donation extends Model
{
    use HasFactory;
    protected $table ='donations';
    protected $primaryKey = 'id';
    protected $fillable = [
        "judul",
        'nama_konsumsi',
        'deskripsi_konsumsi',
        'jumlah_konsumsi',
        'user_id',
        "gambar_konsumsi",
        'lokasi',
        'status',
        'terverifikasi_waktu',
    ];

    public function time()
{
    return $this->hasOne(DonationTime::class);
}

public function tiket()
{
    return $this->hasMany(Tiket::class);
}


public function reason()
{
    return $this->hasOne(DonationReason::class);
}
}
