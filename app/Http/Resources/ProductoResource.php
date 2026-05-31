<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'Id' => $this->Id,
            'Nombre' => $this->Nombre,
            'Marca' => $this->Marca,
            'Talla' => $this->Talla,
            'Color' => $this->Color,
            'Precio' => (float) $this->Precio,
            'Stock' => $this->Stock,
            'Imagen' => $this->Imagen,
            'IdCategoria' => $this->IdCategoria,
            'categoria' => new CategoriaResource($this->whenLoaded('categoria')),
        ];
    }
}
