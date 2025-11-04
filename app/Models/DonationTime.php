<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonationTime extends Model
{
    use HasFactory;
    protected $table ='donation_times';
    protected $primaryKey = 'id';
    protected $fillable = [
        "donation_id",
        'date',
        'from_time',
        'to_time',
    ];
    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }


}
