<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Map extends Model
{
    use HasFactory;
    protected $table = 'map';
    public $timestamps = false;
    
    protected $fillable = [
        'club_id',
        'zone',
        'id_comp',
        'pos_x',
        'pos_y',
        'ping',
        'user_id',
        'login',
        'sos',
    ];
}
