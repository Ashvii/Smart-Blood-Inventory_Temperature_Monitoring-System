<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BloodBank\StoreBloodBankRequest;
use App\Http\Requests\BloodBank\UpdateBloodBankRequest;
use App\Http\Resources\BloodBankResource;
use App\Models\BloodBank;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BloodBankController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $banks = BloodBank::query()
            ->withCount(['refrigerators', 'users'])
            ->with(['refrigerators' => fn ($q) => $q->withCount('bloodBags')])
            ->when(! $user->isAdmin(), fn ($q) => $q->whereIn('id', $user->accessibleBloodBankIds()))
            ->when($request->boolean('active_only'), fn ($q) => $q->where('is_active', true))
            ->orderBy('name')
            ->paginate($request->integer('per_page', 15));

        return api_success(BloodBankResource::collection($banks)->response()->getData(true));
    }

    public function store(StoreBloodBankRequest $request): JsonResponse
    {
        $bank = BloodBank::create($request->safe()->except('user_ids'));

        if ($request->filled('user_ids')) {
            $bank->users()->sync($request->input('user_ids'));
        }

        return api_success(new BloodBankResource($bank->load('users')->loadCount(['refrigerators', 'users'])), 'Blood bank created', 201);
    }

    public function show(Request $request, BloodBank $bloodBank): JsonResponse
    {
        if (! $request->user()->belongsToBloodBank($bloodBank->id)) {
            return api_error('Forbidden.', 403);
        }

        $bloodBank->load(['users', 'refrigerators.latestTemperatureLog'])
            ->loadCount(['refrigerators', 'users', 'bloodBags']);

        return api_success(new BloodBankResource($bloodBank));
    }

    public function update(UpdateBloodBankRequest $request, BloodBank $bloodBank): JsonResponse
    {
        $bloodBank->update($request->safe()->except('user_ids'));

        if ($request->has('user_ids')) {
            $bloodBank->users()->sync($request->input('user_ids', []));
        }

        return api_success(new BloodBankResource($bloodBank->fresh()->load('users')->loadCount(['refrigerators', 'users'])), 'Blood bank updated');
    }

    public function destroy(BloodBank $bloodBank): JsonResponse
    {
        $bloodBank->delete();

        return api_success(null, 'Blood bank deleted');
    }
}
