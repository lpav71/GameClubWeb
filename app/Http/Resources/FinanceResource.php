<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FinanceResource extends JsonResource
{
    /**
     * Преобразование ресурса в массив
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'admin_name' => $this->whenLoaded('admin', fn() => $this->admin->name),
            'shift' => $this->shift,
            'open_shift' => $this->open_shift?->format('d.m.Y H:i'),
            'close_shift' => $this->close_shift?->format('d.m.Y H:i'),
            'cash' => $this->cash,
            'nocash' => $this->nocash,
            'shop_cash' => $this->shop_cash,
            'shop_nocash' => $this->shop_nocash,
            'status' => $this->status ? 'open' : 'closed',
        ];
    }
}
