<?php

namespace App\Http\Resources\Layout;

use App\Http\Resources\Seat\TypeResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SeatResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type'   => new TypeResource($this->whenLoaded('type')),
            'label' => $this->label,
            'position' => $this->position,
    ];
    }
}
