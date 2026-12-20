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

        return $this->balancesForClients($clients->toBase(), $timezone)
            ->sortBy(fn (RetainerBalance $balance): int => $balance->remaining())
            ->values();
    }

    public function forClient(Client $client, string $timezone): ?RetainerBalance
    {
        return $this->forClients(collect([$client]), $timezone)->first();
    }

    /**
     * @param  Collection<int, Client>  $clients
     * @return Collection<int, RetainerBalance>
     */
    public function forClients(Collection $clients, string $timezone): Collection
    {
        $retainerClients = $clients->filter(fn (Client $client): bool => $client->monthly_retainer_hours !== null);

        return $this->balancesForClients($retainerClients, $timezone)
            ->keyBy(fn (RetainerBalance $balance): int => $balance->client->id);
    }

    /**
     * @param  Collection<int, Client>  $clients
     * @return Collection<int, RetainerBalance>
     */
    private function balancesForClients(Collection $clients, string $timezone): Collection
    {
        if ($clients->isEmpty()) {
            return collect();
        }

        $monthStart = CarbonImmutable::now($timezone)->startOfMonth();
        $nextReset = $monthStart->addMonth()->startOfMonth();
        $usedByClient = [];
        foreach ($this->entriesForPeriod($clients->pluck('id')->all(), $monthStart, $nextReset)->cursor() as $entry) {
            $clientId = (int) $entry->getAttribute('retainer_client_id');
            $usedByClient[$clientId] = ($usedByClient[$clientId] ?? 0) + $this->secondsInMonth($entry, $monthStart, $nextReset);
        }

        return $clients->map(fn (Client $client): RetainerBalance => new RetainerBalance(
            $client,
            (int) round((float) $client->monthly_retainer_hours * 3600),
            $usedByClient[$client->id] ?? 0,
            $nextReset,
        ));
    }

    /**
     * @param  Collection<int, TimeEntry>  $entries
     * @return array<int, int>
     */
    public function billableOverageByEntry(Collection $entries, string $timezone): array
    {
        $months = [];
        $allowances = [];
        foreach ($entries as $entry) {
            $client = $entry->retainerClient();
            if ($client === null || ! $client->bill_retainer_overage) {
                continue;
            }

            $allowances[$client->id] = (int) round((float) $client->monthly_retainer_hours * 3600);
            $start = $this->entryStartTimestamp($entry);
            $end = $entry->retainer_end_timestamp ?? $this->legacyEndTimestamp($entry);
            $month = CarbonImmutable::createFromTimestamp($start, $timezone)->startOfMonth();
            do {
                $months[$month->getTimestamp()][$client->id][$entry->id] = true;
                $month = $month->addMonth()->startOfMonth();
            } while ($month->getTimestamp() < $end);
        }

        $overage = [];
        foreach ($months as $timestamp => $selectedByClient) {
            $start = CarbonImmutable::createFromTimestamp($timestamp, $timezone);
            $end = $start->addMonth()->startOfMonth();
            $remaining = $allowances;
            $monthEntries = $this->entriesForPeriod(array_keys($selectedByClient), $start, $end)->get()
                ->sortBy(fn (TimeEntry $entry): array => [$this->entryStartTimestamp($entry), $entry->id]);

            foreach ($monthEntries as $entry) {
                $clientId = (int) $entry->getAttribute('retainer_client_id');
                $seconds = $this->secondsInMonth($entry, $start, $end);
                $covered = min($remaining[$clientId], $seconds);
                $remaining[$clientId] -= $covered;
                if (isset($selectedByClient[$clientId][$entry->id])) {
                    $overage[$entry->id] = ($overage[$entry->id] ?? 0) + $seconds - $covered;
                }
            }
        }

        return $overage;
    }

    private function entryStartTimestamp(TimeEntry $entry): int
    {
        return $entry->retainer_start_timestamp ?? $entry->start_time->getTimestamp();
    }

    /**
     * @param  list<int>  $clientIds
     * @return Builder<TimeEntry>
     */
    private function entriesForPeriod(array $clientIds, CarbonImmutable $start, CarbonImmutable $end): Builder
    {
        $storageTimezone = config()->string('app.timezone');
        $start = $start->setTimezone($storageTimezone);
        $end = $end->setTimezone($storageTimezone);
        $clientColumn = 'coalesce(projects.client_id, time_entries.client_id)';

        return TimeEntry::query()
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
            ->select(['time_entries.id', 'time_entries.start_time', 'time_entries.end_time', 'time_entries.duration', 'retainer_start_timestamp', 'retainer_end_timestamp'])
            ->selectRaw($clientColumn.' as retainer_client_id');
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
