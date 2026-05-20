<?php

namespace App\Actions\Lead;

use App\Models\Lead;
use Illuminate\Database\Eloquent\Collection;

class ExportLeadsAction
{
    public function execute(?string $search = null): Collection
    {
        return Lead::query()
            ->when($search, function ($q, $term) {
                $like = "%{$term}%";
                $q->where(function ($q) use ($like) {
                    $q->where('nome',     'like', $like)
                      ->orWhere('email',    'like', $like)
                      ->orWhere('whatsapp', 'like', $like)
                      ->orWhere('cidade',   'like', $like)
                      ->orWhere('estado',   'like', $like)
                      ->orWhere('perfil',   'like', $like);
                });
            })
            ->latest()
            ->get();
    }
}
