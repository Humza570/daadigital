<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\SubCategory;
use Illuminate\Support\Facades\DB;
class Product extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uid');
    }
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
    
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class, 'product_id');
    }
    public function comments()
    {
        return $this->hasMany(ProductComment::class)->whereNull('parent_id')->where('status', 'active')->with('user_info')->orderBy('id', 'DESC');
    }
    public function allComments()
    {
        return $this->hasMany(ProductComment::class)->where('status', 'active');
    }
    public function getReview()
    {
        return $this->hasMany('App\Models\ProductReview', 'product_id', 'id')->with('user_info')->where('status', 'active')->orderBy('id', 'DESC');
    }
    public function isWishlist()
    {
        // Check if the current authenticated user has this product in their wishlist
        $user = Auth::user();
        if ($user) {
            return $this->wishlists()->where('user_id', $user->id)->exists();
        }
        return false;
    }

    public function histories()
    {
        return $this->hasMany(History::class);
    }
   
}
