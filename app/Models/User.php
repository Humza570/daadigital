<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable implements MustVerifyEmail
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'username',
        'country',
        'city',
        'type',
    ];
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }
    public function billingaddress()
    {
        return $this->hasOne(BillingAdress::class);
    }
    public function countries()
    {
        return $this->belongsTo(Country::class, 'country', 'id');
    }
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'uid');
    }
    public function withdrawalRequests()
    {
        return $this->hasMany(WithdrawalRequest::class);
    }
    public function payoutMethod()
    {
        return $this->hasOne(PayoutMethod::class);
    }
    public function posts()
    {
        return $this->hasMany(BlogPost::class, 'author_id', 'id');
    }
    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function histories()
    {
        return $this->hasMany(History::class);
    }
    public function followers()
    {
        return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id');
    }

    public function followings()
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'following_id');
    }

    public function getTotalSalesAttribute()
    {
        return $this->products()->sum('sales');
    }

    public function getAverageRatingAttribute()
    {
        $totalRating = $this->products()->with('getReview')->get()->sum(function ($product) {
            return $product->getReview->avg('rate');
        });

        $totalProducts = $this->products()->count();

        return $totalProducts > 0 ? $totalRating / $totalProducts : 0;
    }
    public function getTotalRating()
    {
        $products = $this->products()->with('reviews')->get();

        // Initialize the total reviews count
        $totalReviews = 0;

        // Iterate through each product and count the reviews
        foreach ($products as $product) {
            $totalReviews += $product->reviews->count();
        }

        return $totalReviews;
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'user_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }
    public function refunds()
    {
        return $this->hasMany(Refund::class);
    }
    public function sentChats()
    {
        return $this->hasMany(Chats::class, 'send_by');
    }
    public function receivedChats()
    {
        return $this->hasMany(Chats::class, 'send_to');
    }
    public function sellerorderItems()
    {
        return $this->hasManyThrough(OrderItem::class, Product::class, 'uid', 'product_id');
    }

}
