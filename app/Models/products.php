<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class products extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'packing',
        'netwt',
        'category',
        'description',
        'content_per_carton',
        'cartton_dimensions',
        'netwt_per_carton',
        'gross_wt_per_carton',
    ];

    public $timestamps = false;

}
