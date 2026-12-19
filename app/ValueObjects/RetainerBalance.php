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

    public function remainingStatus(): string
    {
        $remaining = $this->remaining();

        return match (true) {
            $remaining <= 0 => 'exhausted',
            $remaining * 4 <= $this->allowance => 'low',
            default => 'available',
        };
    }

    public function usageLabel(): string
    {
        return __(':used of :allowance used', [
            'used' => $this->formatDuration($this->used),
            'allowance' => $this->allowanceLabel(),
        ]);
    }

    public function allowanceLabel(): string
    {
        return $this->formatDuration($this->allowance);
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
