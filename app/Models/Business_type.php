<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Business_type extends Model
{
    use HasFactory;
    
    protected $fillable = ['name'];

    public function locations()
        {
            return $this->hasMany(Business_detail::class);
        }

}
