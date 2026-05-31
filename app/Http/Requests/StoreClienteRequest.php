<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Nombre' => ['required', 'string', 'max:255'],
            'Telefono' => ['nullable', 'string', 'max:50'],
            'Correo' => ['nullable', 'email', 'max:255'],
        ];
    }
}
