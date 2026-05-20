<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome'     => ['sometimes', 'string', 'max:120'],
            'whatsapp' => ['sometimes', 'string', 'max:20'],
            'email'    => ['sometimes', 'email:rfc', 'max:180'],
            'cidade'   => ['sometimes', 'string', 'max:120'],
            'estado'   => ['sometimes', 'string', 'size:2'],
            'perfil'   => ['sometimes', 'string', 'max:60'],
        ];
    }
}
