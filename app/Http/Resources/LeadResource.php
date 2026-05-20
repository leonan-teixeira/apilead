<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeadResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'nome'       => $this->nome,
            'whatsapp'   => $this->whatsapp,
            'email'      => $this->email,
            'cidade'     => $this->cidade,
            'estado'     => $this->estado,
            'perfil'     => $this->perfil,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
