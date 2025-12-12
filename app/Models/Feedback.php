<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedback';
    protected $fillable = [

    'name',
    'email',
    'order_number',
    'product_name',
    'overall_rating',
    'cateogory',
    'feedback',
    'recommend'

    ];
}
