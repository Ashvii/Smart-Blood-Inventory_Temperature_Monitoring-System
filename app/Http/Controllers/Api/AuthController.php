<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\TwoFactorRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\TotpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(protected TotpService $totp) {}

    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->string('email'))->first();

        if (! $user || ! Hash::check($request->string('password'), $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if ($user->two_factor_enabled && $user->two_factor_confirmed_at) {
            $code = $request->input('two_factor_code');

            if (! $code) {
                return api_error('Two-factor authentication code required.', 422, [
                    'two_factor_required' => true,
                ]);
            }

            if (! $this->totp->verify((string) $user->two_factor_secret, (string) $code)) {
                return api_error('Invalid two-factor authentication code.', 422);
            }
        }

        $deviceName = $request->input('device_name', $request->userAgent() ?: 'api-token');
        $token = $user->createToken($deviceName)->plainTextToken;

        return api_success([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => new UserResource($user->load('bloodBanks')),
        ], 'Login successful');
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return api_success(null, 'Logged out successfully');
    }

    public function me(Request $request): JsonResponse
    {
        return api_success(new UserResource($request->user()->load('bloodBanks')));
    }

    public function tokens(Request $request): JsonResponse
    {
        $tokens = $request->user()->tokens()->latest()->get()->map(fn ($token) => [
            'id' => $token->id,
            'name' => $token->name,
            'last_used_at' => $token->last_used_at?->toIso8601String(),
            'created_at' => $token->created_at?->toIso8601String(),
            'is_current' => $request->user()->currentAccessToken()?->id === $token->id,
        ]);

        return api_success($tokens);
    }

    public function revokeToken(Request $request, int $tokenId): JsonResponse
    {
        $deleted = $request->user()->tokens()->where('id', $tokenId)->delete();

        if (! $deleted) {
            return api_error('Token not found.', 404);
        }

        return api_success(null, 'Token revoked');
    }

    public function revokeOtherTokens(Request $request): JsonResponse
    {
        $currentId = $request->user()->currentAccessToken()?->id;

        $request->user()->tokens()->when($currentId, fn ($q) => $q->where('id', '!=', $currentId))->delete();

        return api_success(null, 'Other tokens revoked');
    }

    /**
     * Start TOTP setup: returns secret + otpauth URI + QR URL.
     * 2FA is not enforced until confirmed with a valid code.
     */
    public function enableTwoFactor(Request $request): JsonResponse
    {
        $user = $request->user();
        $secret = $this->totp->generateSecret();
        $issuer = config('app.name', 'Smart Blood Inventory');
        $otpauthUri = $this->totp->provisioningUri($secret, $user->email, $issuer);

        $user->forceFill([
            'two_factor_enabled' => false,
            'two_factor_secret' => $secret,
            'two_factor_confirmed_at' => null,
        ])->save();

        return api_success([
            'two_factor_enabled' => false,
            'pending_confirmation' => true,
            'secret' => $secret,
            'otpauth_uri' => $otpauthUri,
            'qr_code_url' => $this->totp->qrCodeUrl($otpauthUri),
            'note' => 'Scan the QR code (or enter the secret) in Google Authenticator / Authy, then POST /api/auth/2fa/confirm with the 6-digit code.',
        ], 'TOTP secret generated. Confirm with a valid authenticator code to enable 2FA.');
    }

    /**
     * Confirm setup by verifying a live TOTP code, then enable 2FA.
     */
    public function confirmTwoFactor(TwoFactorRequest $request): JsonResponse
    {
        $user = $request->user();

        if (! $user->two_factor_secret) {
            return api_error('No pending 2FA setup. Call /auth/2fa/enable first.', 422);
        }

        if (! $this->totp->verify($user->two_factor_secret, $request->string('code'))) {
            return api_error('Invalid TOTP code. Check your authenticator app and try again.', 422);
        }

        $user->forceFill([
            'two_factor_enabled' => true,
            'two_factor_confirmed_at' => now(),
        ])->save();

        return api_success([
            'two_factor_enabled' => true,
            'confirmed_at' => $user->two_factor_confirmed_at?->toIso8601String(),
        ], 'Two-factor authentication enabled');
    }

    public function disableTwoFactor(Request $request): JsonResponse
    {
        $request->user()->forceFill([
            'two_factor_enabled' => false,
            'two_factor_secret' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        return api_success(null, 'Two-factor authentication disabled');
    }

    public function verifyTwoFactor(TwoFactorRequest $request): JsonResponse
    {
        $user = $request->user();

        if (! $user->two_factor_secret || ! $user->two_factor_enabled) {
            return api_error('Two-factor authentication is not enabled.', 422);
        }

        if (! $this->totp->verify($user->two_factor_secret, $request->string('code'))) {
            return api_error('Invalid two-factor code.', 422);
        }

        return api_success(['verified' => true], 'Two-factor code verified');
    }
}
