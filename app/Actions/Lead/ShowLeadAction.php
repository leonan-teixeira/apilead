<?php

namespace App\Actions\Lead;

use App\Models\Lead;

class ShowLeadAction
{
    public function execute(Lead $lead): Lead
    {
        return $lead;
    }
}
