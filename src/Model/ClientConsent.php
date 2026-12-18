<?php

declare(strict_types=1);

namespace Silon\Model;

final class ClientConsent extends Model
{
    public string $purpose = '';
    public string $channel = '';
    public string $basis = '';
    public string $source = '';
    public string $policy_version = '';
    public ?\DateTimeImmutable $consented_at = null;

    protected static function schema(): array
    {
        return [
            'purpose' => 'string',
            'channel' => 'string',
            'basis' => 'string',
            'source' => 'string',
            'policy_version' => 'string',
            'consented_at' => 'datetime',
        ];
    }
}
