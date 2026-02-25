<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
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
            'client' => [
                'id' => $this->whenLoaded('client', fn() => $this->client->id),
                'login' => $this->whenLoaded('client', fn() => $this->client->login),
                'phone' => $this->whenLoaded('client', fn() => $this->client->phone),
                'email' => $this->whenLoaded('client', fn() => $this->client->email),
            ],
            'zone' => $this->whenLoaded('zone', fn() => $this->zone->name),
            'tariff' => $this->whenLoaded('price', fn() => $this->price->name),
            'map_comp_id' => $this->map_comp_id,
            'time_start' => $this->time_start?->format('H:i'),
            'time_stop' => $this->time_stop?->format('H:i'),
            'date' => $this->time_stop?->format('d.m.Y'),
            'status' => $this->status,
        ];
    }
}
