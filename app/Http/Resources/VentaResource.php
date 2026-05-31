<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VentaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'Id' => $this->Id,
            'Fecha' => $this->Fecha,
            'IdCliente' => $this->IdCliente,
            'IdUsuario' => $this->IdUsuario,
            'Total' => (float) $this->Total,
            'cliente' => new ClienteResource($this->whenLoaded('cliente')),
            'usuario' => $this->whenLoaded('usuario', fn () => [
                'id' => $this->usuario->id,
                'name' => $this->usuario->name,
                'email' => $this->usuario->email,
                'role' => $this->usuario->role,
            ]),
            'detalles' => DetalleVentaResource::collection($this->whenLoaded('detalles')),
        ];
    }
}
