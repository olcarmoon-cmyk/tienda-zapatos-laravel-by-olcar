<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVentaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'IdCliente' => ['required', 'exists:Cliente,Id'],
            'productos' => ['required', 'array'],
            'productos.*' => ['nullable', 'exists:Producto,Id'],
            'cantidades' => ['required', 'array'],
            'cantidades.*' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
