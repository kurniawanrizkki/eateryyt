<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonationReason extends Model
{
    use HasFactory;
    protected $table ='donation_reasons';
    protected $primaryKey = 'id';
    protected $fillable = [
        "donation_id",
        'reason',
        'reason_description',
        'sponsor_name',
        'sponsor_description'
    ];
    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }

}
