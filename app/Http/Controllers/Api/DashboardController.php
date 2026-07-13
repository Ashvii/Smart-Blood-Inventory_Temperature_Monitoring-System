<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AlertResource;
use App\Http\Resources\BloodBagResource;
use App\Models\Alert;
use App\Services\BloodExpiryService;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService,
        protected BloodExpiryService $bloodExpiryService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        return api_success($this->dashboardService->getOverview($request->user()));
    }

    public function live(Request $request): JsonResponse
    {
        return api_success($this->dashboardService->getLiveSnapshot($request->user()));
    }

    public function expiringSoon(Request $request): JsonResponse
    {
        $hours = $request->integer('hours', 24);
        $bags = $this->bloodExpiryService->expiringWithinHours($request->user(), $hours);

        return api_success([
            'hours' => $hours,
            'count' => $bags->count(),
            'bags' => BloodBagResource::collection($bags),
        ]);
    }

    public function expired(Request $request): JsonResponse
    {
        $bags = $this->bloodExpiryService->alreadyExpired($request->user());

        return api_success([
            'count' => $bags->count(),
            'bags' => BloodBagResource::collection($bags),
        ]);
    }

    public function nearRisk(Request $request): JsonResponse
    {
        return api_success(
            $this->bloodExpiryService->nearRiskPercentage($request->user(), $request->integer('hours', 24))
        );
    }

    public function alerts(Request $request): JsonResponse
    {
        $user = $request->user();
        $bankIds = $user->accessibleBloodBankIds();

        $alerts = Alert::query()
            ->with(['refrigerator.bloodBank'])
            ->whereHas('refrigerator', fn ($q) => $q->whereIn('blood_bank_id', $bankIds))
            ->when($request->filled('severity'), fn ($q) => $q->where('severity', $request->string('severity')))
            ->when($request->boolean('unresolved_only'), fn ($q) => $q->unresolved())
            ->latest('started_at')
            ->paginate($request->integer('per_page', 20));

        return api_success(AlertResource::collection($alerts)->response()->getData(true));
    }

    public function resolveAlert(Request $request, Alert $alert): JsonResponse
    {
        $alert->load('refrigerator');

        if (! $request->user()->belongsToBloodBank($alert->refrigerator->blood_bank_id)) {
            return api_error('Forbidden.', 403);
        }

        if (! $request->user()->canManageInventory()) {
            return api_error('Only staff/admin can resolve alerts.', 403);
        }

        $alert->update(['resolved_at' => now()]);

        return api_success(new AlertResource($alert->fresh()->load('refrigerator.bloodBank')), 'Alert resolved');
    }
}
