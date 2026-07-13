<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Extension extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function subcategory()
    {
        return $this->belongsTo(SubCategory::class,'parent_sub_category','id');
    }
    public function childsubcategory()
    {
        return $this->belongsTo(ChildSubCategory::class,'child_sub_category','id');
    }
}
