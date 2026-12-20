<?php

namespace App\Services;

use App\ValueObjects\Money;
use Illuminate\Support\Collection;

class ReportAggregationService
{
    /** @param array<int, int> $overageByEntry */
    public function calculateEarningsByCurrency(Collection $timeEntries, array $overageByEntry): Collection
    {
        return $timeEntries
            ->map(fn ($entry) => $entry->calculateBillableEarnings($overageByEntry[$entry->id] ?? 0))
            ->filter()
            ->groupBy(fn ($earnings) => $earnings->currency->value)
            ->map(function ($currencyEarnings) {
                $currency = $currencyEarnings->first()->currency;
                $totalAmount = $currencyEarnings->sum('amount');

                return new Money($totalAmount, $currency);
            });
    }

    /** @param array<int, int> $overageByEntry */
    public function calculateProjectTotals(Collection $timeEntries, array $overageByEntry): Collection
    {
        return $timeEntries
            ->groupBy('project_id')
            ->map(function ($entries) use ($overageByEntry) {
                $firstEntry = $entries->first();
                $project = $firstEntry->project;

                if ($project && ! $project->relationLoaded('client')) {
                    $project->load('client');
                }

                $hours = $entries->sum('duration') / 3600;

                return [
                    'project' => $project,
                    'hours' => $hours,
                    'earningsByCurrency' => $this->calculateEarningsByCurrency($entries, $overageByEntry),
                    'entry_count' => $entries->count(),
                ];
            })
            ->sortByDesc('hours')
            ->values();
    }

    public function calculateTotalHours(Collection $timeEntries): float
    {
        return $timeEntries->sum('duration') / 3600;
    }
}
