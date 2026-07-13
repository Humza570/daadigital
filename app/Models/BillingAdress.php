<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillingAdress extends Model
{
    protected $table = 'billing_address';
    use HasFactory;
    protected $guarded = [];
}
