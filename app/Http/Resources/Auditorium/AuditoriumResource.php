<?php

namespace App\Http\Resources\Auditorium;

use App\Http\Resources\Layout\LayoutResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuditoriumResource extends JsonResource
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
            'name' => $this->name,
            'type' => new TypeResource($this->whenLoaded('type')),
            'layout' => new LayoutResource($this->whenLoaded('layout'))
        ];
    }
}
