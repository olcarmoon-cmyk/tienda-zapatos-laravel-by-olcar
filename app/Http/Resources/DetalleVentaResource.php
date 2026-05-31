<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetalleVentaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'Id' => $this->Id,
            'IdVenta' => $this->IdVenta,
            'IdProducto' => $this->IdProducto,
            'Cantidad' => $this->Cantidad,
            'Precio' => (float) $this->Precio,
            'SubTotal' => (float) $this->SubTotal,
            'producto' => new ProductoResource($this->whenLoaded('producto')),
        ];
    }
}
