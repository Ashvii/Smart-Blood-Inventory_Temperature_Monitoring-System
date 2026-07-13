<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Refrigerator\StoreRefrigeratorRequest;
use App\Http\Requests\Refrigerator\UpdateRefrigeratorRequest;
use App\Http\Requests\TemperatureLog\StoreTemperatureLogRequest;
use App\Http\Resources\RefrigeratorResource;
use App\Http\Resources\TemperatureLogResource;
use App\Models\Refrigerator;
use App\Models\TemperatureLog;
use App\Services\AlertDetectionService;
use App\Services\CacheInvalidationService;
use App\Services\TemperatureRiskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RefrigeratorController extends Controller
{
    public function __construct(
        protected TemperatureRiskService $temperatureRiskService,
        protected AlertDetectionService $alertDetectionService,
        protected CacheInvalidationService $cacheInvalidation,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Refrigerator::class);

        $user = $request->user();

        $refrigerators = Refrigerator::query()
            ->with(['bloodBank', 'latestTemperatureLog'])
            ->withCount(['bloodBags', 'temperatureLogs', 'alerts'])
            ->when(! $user->isAdmin(), fn ($q) => $q->whereIn('blood_bank_id', $user->accessibleBloodBankIds()))
            ->when($request->filled('blood_bank_id'), fn ($q) => $q->where('blood_bank_id', $request->integer('blood_bank_id')))
            ->when($request->boolean('active_only'), fn ($q) => $q->where('is_active', true))
            ->when(
                $request->boolean('with_available_bags'),
                fn ($q) => $q->whereHas('bloodBags', fn ($bags) => $bags->available())
            )
            ->orderBy('name')
            ->paginate($request->integer('per_page', 15));

        return api_success(RefrigeratorResource::collection($refrigerators)->response()->getData(true));
    }

    public function store(StoreRefrigeratorRequest $request): JsonResponse
    {
        if (! $request->user()->belongsToBloodBank((int) $request->input('blood_bank_id'))) {
            return api_error('Forbidden for this blood bank.', 403);
        }

        $fridge = Refrigerator::create($request->validated());

        return api_success(new RefrigeratorResource($fridge->load('bloodBank')), 'Refrigerator created', 201);
    }

    public function show(Refrigerator $refrigerator): JsonResponse
    {
        $this->authorize('view', $refrigerator);

        $refrigerator->load(['bloodBank', 'latestTemperatureLog'])
            ->loadCount(['bloodBags', 'temperatureLogs', 'alerts']);

        return api_success(new RefrigeratorResource($refrigerator));
    }

    public function update(UpdateRefrigeratorRequest $request, Refrigerator $refrigerator): JsonResponse
    {
        $this->authorize('update', $refrigerator);

        $refrigerator->update($request->validated());

        return api_success(new RefrigeratorResource($refrigerator->fresh()->load('bloodBank')), 'Refrigerator updated');
    }

    public function destroy(Refrigerator $refrigerator): JsonResponse
    {
        $this->authorize('delete', $refrigerator);
        $refrigerator->delete();

        return api_success(null, 'Refrigerator deleted');
    }

    public function storeTemperatureLog(StoreTemperatureLogRequest $request, Refrigerator $refrigerator): JsonResponse
    {
        $log = TemperatureLog::create([
            'refrigerator_id' => $refrigerator->id,
            'temperature' => $request->input('temperature'),
            'recorded_at' => $request->input('recorded_at', now()),
        ]);

        $this->alertDetectionService->evaluate($refrigerator);
        $this->cacheInvalidation->forgetAfterTemperatureChange(
            $refrigerator->id,
            $refrigerator->blood_bank_id
        );

        return api_success(new TemperatureLogResource($log), 'Temperature logged', 201);
    }

    public function temperatureLogs(Request $request, Refrigerator $refrigerator): JsonResponse
    {
        $this->authorize('view', $refrigerator);

        $logs = $refrigerator->temperatureLogs()
            ->when($request->filled('from'), fn ($q) => $q->where('recorded_at', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->where('recorded_at', '<=', $request->date('to')))
            ->latest('recorded_at')
            ->paginate($request->integer('per_page', 50));

        return api_success(TemperatureLogResource::collection($logs)->response()->getData(true));
    }

    public function riskAnalysis(Request $request, Refrigerator $refrigerator): JsonResponse
    {
        $this->authorize('view', $refrigerator);

        $date = $request->filled('date') ? $request->date('date') : now();
        $analysis = $this->temperatureRiskService->analyze($refrigerator, $date);

        return api_success([
            'refrigerator' => new RefrigeratorResource($refrigerator->load('bloodBank')),
            'analysis' => $analysis,
        ]);
    }
}
