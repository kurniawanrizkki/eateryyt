<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TiketUser extends Model
{
    use HasFactory;
    protected $table ='ticket_users';
    protected $primaryKey = 'id';
    protected $fillable = [
        "user_id",
        'token',
        'donation_id',
        'claimed_food'
    ];
}
