<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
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
            'description' => $this->descript_admin,
            'created_at' => $this->create_dt?->format('d.m.Y H:i'),
            'end_at' => $this->end_dt?->format('d.m.Y H:i'),
            'admin' => $this->whenLoaded('admin', fn() => $this->admin->name),
            'executor' => $this->whenLoaded('executor', fn() => $this->executor->name),
            'status' => [
                'id' => $this->status,
                'label' => $this->whenLoaded('statusDescription', fn() => $this->statusDescription->description),
                'color' => $this->whenLoaded('statusDescription', fn() => $this->statusDescription->color),
            ],
        ];
    }
}
