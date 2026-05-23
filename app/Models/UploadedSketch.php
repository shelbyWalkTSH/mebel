<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UploadedSketch extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'file_path',
        'description'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}