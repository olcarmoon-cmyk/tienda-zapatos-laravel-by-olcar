<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Nombre' => ['required', 'string', 'max:255'],
            'Marca' => ['nullable', 'string', 'max:255'],
            'Talla' => ['nullable', 'integer', 'min:1'],
            'Color' => ['nullable', 'string', 'max:255'],
            'Precio' => ['required', 'numeric', 'min:0'],
            'Stock' => ['required', 'integer', 'min:0'],
            'Imagen' => ['nullable', 'image', 'max:2048'],
            'IdCategoria' => ['required', 'exists:Categoria,Id'],
        ];
    }
}
