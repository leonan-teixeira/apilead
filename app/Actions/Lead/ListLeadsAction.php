<?php

namespace App\Actions\Lead;

use App\Models\Lead;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListLeadsAction
{
    public function execute(int $perPage = 15, ?string $search = null): LengthAwarePaginator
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
            ->paginate($perPage)
            ->withQueryString();
    }
}
