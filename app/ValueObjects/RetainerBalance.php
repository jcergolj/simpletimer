<?php

declare(strict_types=1);

namespace App\ValueObjects;

use App\Models\Client;
use Carbon\CarbonImmutable;

final readonly class RetainerBalance
{
    public function __construct(
        public Client $client,
        public int $allowance,
        public int $used,
        public CarbonImmutable $resetsAt,
    ) {}

    public function remaining(): int
    {
        return $this->allowance - $this->used;
    }

    public function usageLabel(): string
    {
        return __(':used of :allowance used', [
            'used' => $this->formatDuration($this->used),
            'allowance' => $this->formatDuration($this->allowance),
        ]);
    }

    public function remainingLabel(): string
    {
        $remaining = $this->remaining();
        $duration = $this->formatDuration(abs($remaining));

        return $remaining < 0
            ? __(':duration over allowance', ['duration' => $duration])
            : __(':duration left', ['duration' => $duration]);
    }

    private function formatDuration(int $seconds): string
    {
        $duration = Duration::fromSeconds($seconds)->formatted();
        $remainder = $seconds % 60;

        if ($remainder === 0) {
            return $duration;
        }

        return $seconds < 60 ? "{$remainder}s" : "{$duration} {$remainder}s";
    }
}
