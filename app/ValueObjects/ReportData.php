<?php

declare(strict_types=1);

namespace App\ValueObjects;

use Illuminate\Support\Collection;

readonly class ReportData
{
    /** @param array<int, int> $overageByEntry */
    public function __construct(
        public Collection $timeEntries,
        public float $totalHours,
        public Collection $earningsByCurrency,
        public Collection $projectTotals,
        public DateRangeFilter $dateFilter,
        public array $overageByEntry = [],
    ) {}
}
