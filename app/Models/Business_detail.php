<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use MatanYadaev\EloquentSpatial\Traits\HasSpatial;
use MatanYadaev\EloquentSpatial\Objects\Point;

class Business_detail extends Model
{
    use HasSpatial;
    use HasFactory;


    protected $fillable = [
        'business_types_id',
        'name',
        'images',
        'location',
    ];

    protected $casts = [
        'location' => Point::class,
        
    ];

    // Relationship
    public function type()
    {
        return $this->belongsTo(Business_type::class,'business_type_id');
    }
}
