<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashboxSetting extends Model
{
    use HasFactory;
    protected $table = 'cashbox_setting';
    public $timestamps = false;
}
