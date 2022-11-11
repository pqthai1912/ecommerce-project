<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    // bua sau tiep tuc viết hàm CRUD cho product + triển khai giao diện
    protected $fillable = [
        'category_id',
        'seller_id',
        'small_description',
        'description',
        'image',
        'qty',
        'tax',
        'status',
        'trending',
        'meta_title',
        'meta_keywords',
        'meta_description',
    ];
}
