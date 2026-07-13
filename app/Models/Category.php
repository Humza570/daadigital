<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\SubCategory;
use App\Models\Product;
class Category extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function subcategory()
    {
        return $this->hasMany(SubCategory::class,'parent_category','id');
    }
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }
}
