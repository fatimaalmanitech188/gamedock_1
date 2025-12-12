<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'description',
        'price',
        'category',
        'image',
        'stock',
        'is_featured'
    ];

    protected $cast = [
    'price' => 'decimal:2',
    'stock' => 'integer',
    'is_featured' => 'boolean'
    
    ];
}
