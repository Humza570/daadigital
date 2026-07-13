<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class BlogComment extends Model
{
    protected $fillable = [
        'user_id', 
        'post_id', 
        'comment', 
        'replied_comment', 
        'parent_id', 
        'status',
    ];

    public function user_info()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public static function getAllComments()
    {
        return self::with('user_info')->paginate(10);
    }

    public static function getAllUserComments()
    {
        return self::where('user_id', Auth::id())->with('user_info')->paginate(10);
    }

    public function post()
    {
        return $this->belongsTo(BlogPost::class, 'post_id', 'id');
    }
    
    public function replies()
    {
        return $this->hasMany(BlogComment::class, 'parent_id')
                    ->where('status', 'active');
    }

    public function isAuthUserParent()
    {
        if ($this->user_id == Auth::id()) {
            return true;
        }

        if ($this->parent_id) {
            return $this->parent->isAuthUserParent();
        }

        return false;
    }

    public function parent()
    {
        return $this->belongsTo(BlogComment::class, 'parent_id');
    }
}
