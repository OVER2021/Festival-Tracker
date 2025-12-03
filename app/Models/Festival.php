<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Festival extends Model
{
    use HasFactory;

    protected $fillable = ['name','start_date','end_date','ticket_price','location_id'];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function artists()
    {
        return $this->belongsToMany(Artist::class)->withTimestamps();
    }
}
