<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClienteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'Id' => $this->Id,
            'Nombre' => $this->Nombre,
            'Telefono' => $this->Telefono,
            'Correo' => $this->Correo,
        ];
    }
}
