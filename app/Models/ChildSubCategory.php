<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Extension;

class ChildSubCategory extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function parentsubcategory()
    {
        return $this->belongsTo(SubCategory::class,'sub_category','id');
    }
    public function parentcategory()
    {
        return $this->belongsTo(Category::class,'parent_category','id');
    }
    public function extension()
    {
        return $this->hasOne(Extension::class,'child_sub_category','id');
    }
}
