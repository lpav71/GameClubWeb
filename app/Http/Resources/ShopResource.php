<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShopResource extends JsonResource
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
            'product' => $this->product,
            'price' => $this->price,
            'quantity' => $this->num,
            'barcode' => $this->barcode,
            'type' => $this->whenLoaded('productType', fn() => [
                'id' => $this->types,
                'name' => $this->productType->name,
            ]),
            'icon' => $this->icon,
            'show_in_client' => (bool) $this->shell_show,
        ];
    }
}
