<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashboxConnectType extends Model
{
    /**
     * Имя таблицы, связанной с моделью.
     *
     * @var string
     */
    protected $table = 'cashbox_connect_type';

    /**
     * Атрибуты, которые можно назначать массово.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
    ];

    /**
     * Отключаем временные метки.
     *
     * @var bool
     */
    public $timestamps = false;
}
