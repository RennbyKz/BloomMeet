<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'age' => $this->age,
            'gender' => $this->gender,
            'bio' => $this->bio,
            'interests' => $this->whenLoaded('interests', fn () => $this->interests->map(fn ($i) => [
                'id' => $i->id,
                'name' => $i->name,
            ])),
        ];
    }
}
