<?php

namespace App\Http\Resources;


use Illuminate\Http\Resources\Json\JsonResource;


class ProductResource extends JsonResource

{

    public function toArray($request)

    {

        return [

            'id' => $this->id,

            'name' => $this->name,

            'description' => $this->pivot->description,

            'price' => $this->pivot->price,

            'image' => $this->pivot->image,

            'quantity' => $this->pivot->quantity

        ];
    }
}
