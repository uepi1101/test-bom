<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bom extends Model
{
    protected $fillable = [
        'model_number',
        'name',
        'maker',
        'required_quantity',
        'deducted_quantity',
        'ordered_quantity',
    ];
}