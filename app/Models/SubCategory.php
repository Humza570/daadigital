<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Extension;

class SubCategory extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function parentcategory()
    {
        return $this->belongsTo(Category::class,'parent_category','id');
    }
    public function products()
    {
        return $this->hasMany(Product::class,'sub_category_id','id');
    }
    public function childsubcategory()
    {
        return $this->hasMany(ChildSubCategory::class,'sub_category','id');
    }
    public function extension()
    {
        return $this->hasMany(Extension::class,'parent_sub_category','id');
    }
}
