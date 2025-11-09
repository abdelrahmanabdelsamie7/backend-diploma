<?php

namespace App\Models;

use App\Traits\UsesUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory, UsesUuid;
    protected $table = 'categories';
    // اسماء ال columns
    protected $fillable = ['title', 'descritption'];

    // Relationship

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}