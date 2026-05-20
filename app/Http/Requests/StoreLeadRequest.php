<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome'     => ['required', 'string', 'max:120'],
            'whatsapp' => ['required', 'string', 'max:20'],
            'email'    => ['required', 'email:rfc', 'max:180'],
            'cidade'   => ['required', 'string', 'max:120'],
            'estado'   => ['required', 'string', 'size:2'],
            'perfil'   => ['required', 'string', 'max:60'],
            'consent'  => ['required', 'accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'consent.accepted' => 'É necessário aceitar os termos para prosseguir.',
        ];
    }
}
