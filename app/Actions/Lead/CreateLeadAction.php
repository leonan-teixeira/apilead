<?php

namespace App\Actions\Lead;

use App\Models\Lead;
use Illuminate\Http\Request;

class CreateLeadAction
{
    public function execute(array $data, Request $request): Lead
    {
        $data['ip']         = $request->ip();
        $data['user_agent'] = $request->userAgent();

        return Lead::create($data);
    }
}
