<?php

namespace Tests\Unit;

use App\Services\TotpService;
use Tests\TestCase;

class TotpServiceTest extends TestCase
{
    private TotpService $totp;

    protected function setUp(): void
    {
        parent::setUp();
        $this->totp = new TotpService;
    }

    public function test_generate_secret_is_base32_of_requested_length(): void
    {
        $secret = $this->totp->generateSecret(20);

        $this->assertSame(20, strlen($secret));
        $this->assertMatchesRegularExpression('/^[A-Z2-7]+$/', $secret);
    }

    public function test_current_code_is_six_digits_and_verifies(): void
    {
        $secret = 'JBSWY3DPEHPK3PXP';
        $code = $this->totp->currentCode($secret);

        $this->assertMatchesRegularExpression('/^\d{6}$/', $code);
        $this->assertTrue($this->totp->verify($secret, $code));
    }

    public function test_verify_rejects_invalid_codes(): void
    {
        $secret = 'JBSWY3DPEHPK3PXP';

        $this->assertFalse($this->totp->verify($secret, '000000'));
        $this->assertFalse($this->totp->verify($secret, 'abcdef'));
        $this->assertFalse($this->totp->verify($secret, '123'));
    }

    public function test_provisioning_uri_and_qr_url(): void
    {
        $secret = 'JBSWY3DPEHPK3PXP';
        $uri = $this->totp->provisioningUri($secret, 'admin@bloodbank.test', 'Smart Blood');

        $this->assertStringStartsWith('otpauth://totp/', $uri);
        $this->assertStringContainsString('secret=JBSWY3DPEHPK3PXP', $uri);
        $this->assertStringContainsString('issuer=', $uri);

        $qr = $this->totp->qrCodeUrl($uri);
        $this->assertStringContainsString('api.qrserver.com', $qr);
        $this->assertStringContainsString(rawurlencode($uri), $qr);
    }
}
