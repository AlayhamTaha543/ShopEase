<?php

namespace App\Http\Resources;


use Illuminate\Http\Resources\Json\JsonResource;


class StoreResource extends JsonResource

{

    public function toArray($request)

    {

        return [

            'id' => $this->id,

            'name' => $this->name,

            'description' => $this->description,
            'store_logo' => $this->store_logo, // Include the store logo


            'products' => ProductResource::collection($this->whenLoaded('products'))

        ];
    }
}
