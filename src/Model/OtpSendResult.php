<?php

declare(strict_types=1);

namespace Silon\Model;

use DateTimeImmutable;

/**
 * 202 body of `POST /api/v1/otp/send/`.
 */
final class OtpSendResult extends Model
{
    /** Opaque id for this OTP; pass it back to `otp.verify`. */
    public string $otp_id = '';

    /** Verifying after this raises {@see \Silon\Exception\GoneException} (410). */
    public ?DateTimeImmutable $expires_at = null;

    /** Primary channel the code was dispatched over (decided by the purpose). */
    public string $channel = '';

    /**
     * Every channel this one code actually went out over, primary first
     * (e.g. `['email', 'whatsapp']`). Still one code and one `otp_id` —
     * verify once, whichever copy the recipient reads. A channel that failed
     * to dispatch is absent. Empty against servers predating multi-channel
     * delivery; fall back to `channel`.
     *
     * @var list<string>
     */
    public array $channels = [];

    /**
     * `false` when the OTP was issued by a test-mode (`sk_test_`) request —
     * never dispatched; the magic code `000000` verifies.
     */
    public bool $livemode = true;

    /** @var list<string> */
    public array $task_ids = [];

    /** Only returned for opted-in purposes on the initial send. Never log this code. */
    public ?string $code = null;

    protected static function schema(): array
    {
        return [
            'otp_id' => 'string',
            'expires_at' => 'datetime',
            'channel' => 'string',
            'channels' => 'mixed',
            'livemode' => 'bool',
            'task_ids' => 'mixed',
            'code' => 'string',
        ];
    }
}
