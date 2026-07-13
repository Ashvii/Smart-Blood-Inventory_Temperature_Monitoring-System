<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BloodBag\StoreBloodBagRequest;
use App\Http\Requests\BloodBag\UpdateBloodBagRequest;
use App\Http\Resources\BloodBagResource;
use App\Models\BloodBag;
use App\Models\Refrigerator;
use App\Services\BloodBagService;
use App\Services\CacheInvalidationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BloodBagController extends Controller
{
    public function __construct(
        protected BloodBagService $bloodBagService,
        protected CacheInvalidationService $cacheInvalidation,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', BloodBag::class);

        $bags = $this->bloodBagService->list($request->user(), $request->all());

        return api_success(BloodBagResource::collection($bags)->response()->getData(true));
    }

    public function store(StoreBloodBagRequest $request): JsonResponse
    {
        $refrigerator = Refrigerator::findOrFail($request->input('refrigerator_id'));

        if (! $request->user()->belongsToBloodBank($refrigerator->blood_bank_id)) {
            return api_error('Forbidden for this refrigerator blood bank.', 403);
        }

        $bag = $this->bloodBagService->create($request->validated());
        $this->cacheInvalidation->forgetAfterBloodBagChange($refrigerator->blood_bank_id);

        return api_success(new BloodBagResource($bag), 'Blood bag created', 201);
    }

    public function show(BloodBag $bloodBag): JsonResponse
    {
        $bloodBag->load(['refrigerator.bloodBank']);
        $this->authorize('view', $bloodBag);

        return api_success(new BloodBagResource($bloodBag));
    }

    public function update(UpdateBloodBagRequest $request, BloodBag $bloodBag): JsonResponse
    {
        $this->authorize('update', $bloodBag);

        $bloodBankId = $bloodBag->refrigerator->blood_bank_id;
        $bag = $this->bloodBagService->update($bloodBag, $request->validated());
        $this->cacheInvalidation->forgetAfterBloodBagChange($bloodBankId);

        return api_success(new BloodBagResource($bag), 'Blood bag updated');
    }

    public function destroy(BloodBag $bloodBag): JsonResponse
    {
        $this->authorize('delete', $bloodBag);

        $bloodBankId = $bloodBag->refrigerator->blood_bank_id;
        $this->bloodBagService->delete($bloodBag);
        $this->cacheInvalidation->forgetAfterBloodBagChange($bloodBankId);

        return api_success(null, 'Blood bag deleted');
    }
}
