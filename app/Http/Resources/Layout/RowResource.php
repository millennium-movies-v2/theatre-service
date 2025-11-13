<?php

namespace App\Http\Resources\Layout;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RowResource extends JsonResource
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
            'label' => $this->label,
            'position' => $this->positon,
            'seats' => SeatResource::collection($this->whenLoaded('seats')),
        ];
    }
}
