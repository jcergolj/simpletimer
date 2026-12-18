<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Client;
use App\Models\TimeEntry;
use App\ValueObjects\RetainerBalance;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class RetainerBalances
{
    /** @return Collection<int, RetainerBalance> */
    public function forMonth(string $timezone): Collection
    {
        $clients = Client::query()->whereNotNull('monthly_retainer_hours')->orderBy('name')->orderBy('id')->get();

        if ($clients->isEmpty()) {
            return collect();
        }

        $monthStart = CarbonImmutable::now($timezone)->startOfMonth();
        $nextReset = $monthStart->addMonth()->startOfMonth();
        $storageTimezone = config()->string('app.timezone');
        $start = $monthStart->setTimezone($storageTimezone);
        $end = $nextReset->setTimezone($storageTimezone);

        $clientColumn = 'coalesce(projects.client_id, time_entries.client_id)';
        $clientIds = $clients->modelKeys();

        $entries = TimeEntry::query()
            ->completed()
            ->leftJoin('projects', 'projects.id', '=', 'time_entries.project_id')
            ->where(function (Builder $query) use ($clientIds): void {
                $query->whereIntegerInRaw('projects.client_id', $clientIds)
                    ->orWhere(function (Builder $directEntries) use ($clientIds): void {
                        $directEntries->whereNull('projects.client_id')
                            ->whereIntegerInRaw('time_entries.client_id', $clientIds);
                    });
            })
            ->where(function (Builder $query) use ($start, $end): void {
                $query->where(function (Builder $exact) use ($start, $end): void {
                    $exact->where('retainer_start_timestamp', '<', $end->getTimestamp())
                        ->where('retainer_end_timestamp', '>', $start->getTimestamp());
                })->orWhere(function (Builder $legacy) use ($start, $end): void {
                    $legacy->where(fn (Builder $missing) => $missing->whereNull('retainer_start_timestamp')
                        ->orWhereNull('retainer_end_timestamp'))
                        ->where('start_time', '<', $end->addDay())
                        ->where('end_time', '>', $start->subDay());
                });
            })
            ->select(['time_entries.start_time', 'time_entries.end_time', 'time_entries.duration', 'retainer_start_timestamp', 'retainer_end_timestamp'])
            ->selectRaw($clientColumn.' as retainer_client_id')
            ->cursor();

        $usedByClient = [];
        foreach ($entries as $entry) {
            $clientId = (int) $entry->getAttribute('retainer_client_id');
            $usedByClient[$clientId] = ($usedByClient[$clientId] ?? 0) + $this->secondsInMonth($entry, $start, $end);
        }

        return $clients->toBase()
            ->map(fn (Client $client): RetainerBalance => new RetainerBalance(
                $client,
                (int) round((float) $client->monthly_retainer_hours * 3600),
                $usedByClient[$client->id] ?? 0,
                $nextReset,
            ))
            ->sortBy(fn (RetainerBalance $balance): int => $balance->remaining())
            ->values();
    }

    private function secondsInMonth(TimeEntry $entry, CarbonImmutable $start, CarbonImmutable $end): int
    {
        if ($entry->retainer_start_timestamp !== null && $entry->retainer_end_timestamp !== null) {
            return $this->overlapSeconds($entry->retainer_start_timestamp, $entry->retainer_end_timestamp, $start, $end);
        }

        $entryStart = $entry->start_time->getTimestamp();
        $entryEnd = $this->legacyEndTimestamp($entry);

        if ($entryStart >= $start->getTimestamp() && $entryEnd <= $end->getTimestamp()) {
            return max(0, $entry->duration ?? 0);
        }

        return $this->overlapSeconds($entryStart, $entryEnd, $start, $end);
    }

    private function legacyEndTimestamp(TimeEntry $entry): int
    {
        $start = $entry->start_time;
        $end = $entry->end_time;

        if ($end === null) {
            return $start->getTimestamp();
        }

        $wallEnd = $end->getTimestamp();

        if ($wallEnd - $start->getTimestamp() === $entry->duration) {
            return $wallEnd;
        }

        return RetainerEntryTimes::recoverLegacyEnd($start, $end, $entry->duration) ?? $wallEnd;
    }

    private function overlapSeconds(int $entryStart, int $entryEnd, CarbonImmutable $start, CarbonImmutable $end): int
    {
        return max(0, min($entryEnd, $end->getTimestamp()) - max($entryStart, $start->getTimestamp()));
    }
}
