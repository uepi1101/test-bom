<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['model_number', 'name', 'maker', 'shortage_quantity', 'status'];
}