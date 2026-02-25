<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Finance extends Model
{
    use HasFactory;
    protected $table = 'finance';
    public $timestamps = false;

    protected $fillable = ['open_shift', 'close_shift'];

    protected $casts = [
        'open_shift' => 'datetime',
        'close_shift' => 'datetime',
    ];
}
