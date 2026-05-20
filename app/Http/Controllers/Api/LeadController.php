<?php

namespace App\Http\Controllers\Api;

use App\Actions\Lead\CreateLeadAction;
use App\Actions\Lead\DeleteLeadAction;
use App\Actions\Lead\ExportLeadsAction;
use App\Actions\Lead\ListLeadsAction;
use App\Actions\Lead\ShowLeadAction;
use App\Actions\Lead\UpdateLeadAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLeadRequest;
use App\Http\Requests\UpdateLeadRequest;
use App\Http\Resources\LeadResource;
use App\Models\Lead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class LeadController extends Controller
{
    public function index(Request $request, ListLeadsAction $action): AnonymousResourceCollection
    {
        $perPage = (int) $request->query('per_page', 15);
        $search  = $request->query('search');

        return LeadResource::collection($action->execute($perPage, $search));
    }

    public function export(Request $request, ExportLeadsAction $action): AnonymousResourceCollection
    {
        return LeadResource::collection($action->execute($request->query('search')));
    }

    public function store(StoreLeadRequest $request, CreateLeadAction $action): JsonResponse
    {
        $lead = $action->execute($request->validated(), $request);

        return LeadResource::make($lead)
            ->additional(['message' => 'Lead registrado com sucesso.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Lead $lead, ShowLeadAction $action): LeadResource
    {
        return LeadResource::make($action->execute($lead));
    }

    public function update(UpdateLeadRequest $request, Lead $lead, UpdateLeadAction $action): LeadResource
    {
        return LeadResource::make($action->execute($lead, $request->validated()));
    }

    public function destroy(Lead $lead, DeleteLeadAction $action): Response
    {
        $action->execute($lead);

        return response()->noContent();
    }
}
