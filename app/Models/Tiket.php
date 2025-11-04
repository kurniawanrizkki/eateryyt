<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    use HasFactory;
    protected $table ='tickets';
    protected $primaryKey = 'id';
    protected $fillable = [
        "donation_id",
        'token',
        "claimed"
    ];
}
