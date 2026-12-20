<?php

namespace App\Models;

use App\Services\RetainerEntryTimes;
use App\ValueObjects\Money;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property Carbon $start_time
 * @property Carbon|null $end_time
 * @property int|null $duration
 * @property int|null $retainer_start_timestamp
 * @property int|null $retainer_end_timestamp
 * @property string|null $notes
 * @property int|null $client_id
 * @property int|null $project_id
 * @property Client|null $client
 * @property Project|null $project
 * @property Money|null $hourlyRate
 * @property string $formattedDuration
 */
class TimeEntry extends Model
{
    use HasFactory;

    protected $hidden = ['retainer_start_timestamp', 'retainer_end_timestamp'];

    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'duration' => 'integer',
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'retainer_start_timestamp' => 'integer',
            'retainer_end_timestamp' => 'integer',
            'client_id' => 'integer',
            'project_id' => 'integer',
        ];
    }

    protected function startTime(): Attribute
    {
        return Attribute::make(
            set: fn (mixed $value): array => $this->timeAttributes('start_time', 'retainer_start_timestamp', $value),
        );
    }

    protected function endTime(): Attribute
    {
        return Attribute::make(
            set: fn (mixed $value): array => $this->timeAttributes('end_time', 'retainer_end_timestamp', $value),
        );
    }

    /**
     * Keep the existing wall time and capture the instant for retainer splits.
     * When a date input resubmits an unchanged wall time without an offset,
     * retain the original instant rather than reinterpreting a repeated hour.
     *
     * @return array<string, int|string|null>
     */
    private function timeAttributes(string $wallColumn, string $timestampColumn, mixed $value): array
    {
        if ($value === null) {
            return [$wallColumn => null, $timestampColumn => null];
        }

        $wallTime = $this->fromDateTime($value);
        $savedInstant = $this->attributes[$timestampColumn] ?? null;

        if (is_string($value) && $this->resubmitsWallTime($wallColumn, $wallTime, $value)) {
            return [$wallColumn => $wallTime, $timestampColumn => $savedInstant];
        }

        $instant = $value instanceof DateTimeInterface ? $value : $this->asDateTime($value);

        return [$wallColumn => $wallTime, $timestampColumn => $instant->getTimestamp()];
    }

    private function resubmitsWallTime(string $column, ?string $wallTime, string $input): bool
    {
        $previousWallTime = $this->attributes[$column] ?? null;

        if ($previousWallTime === null || date_parse($input)['is_localtime']) {
            return false;
        }

        if ($previousWallTime === $wallTime) {
            return true;
        }

        return preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/D', $input) === 1
            && str_replace(' ', 'T', substr($previousWallTime, 0, 16)) === $input;
    }

    /** @return array{retainer_start_timestamp: ?int, retainer_end_timestamp: ?int}|null */
    public function retainerTimestampsForEdit(string $startInput, string $endInput): ?array
    {
        $originalStart = $this->start_time;
        $originalEnd = $this->end_time;
        $knownStart = $this->retainer_start_timestamp;
        $knownEnd = $this->retainer_end_timestamp;

        if ($knownStart === null && RetainerEntryTimes::otherOccurrence($originalStart) === null) {
            $knownStart = $originalStart->getTimestamp();
        }

        if ($knownEnd === null && $originalEnd !== null) {
            $knownEnd = RetainerEntryTimes::otherOccurrence($originalEnd) === null
                ? $originalEnd->getTimestamp()
                : RetainerEntryTimes::recoverLegacyEnd($originalStart, $originalEnd, $this->duration);
        }

        $startCandidates = $this->retainerEditCandidates('start_time', $startInput, $knownStart);
        $endCandidates = $this->retainerEditCandidates('end_time', $endInput, $knownEnd);

        foreach ($startCandidates as $start) {
            foreach ($endCandidates as $end) {
                if ($start === null || $end === null || $start <= $end) {
                    return ['retainer_start_timestamp' => $start, 'retainer_end_timestamp' => $end];
                }
            }
        }

        return null;
    }

    /** @return list<int|null> */
    private function retainerEditCandidates(string $column, string $input, ?int $knownTimestamp): array
    {
        $time = $this->asDateTime($input);

        if ($this->resubmitsWallTime($column, $time->format($this->getDateFormat()), $input)) {
            return [$knownTimestamp];
        }

        $timestamp = $time->getTimestamp();
        $alternative = date_parse($input)['is_localtime'] ? null : RetainerEntryTimes::otherOccurrence($time);

        return $alternative === null ? [$timestamp] : [$timestamp, $alternative];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function scopeCompleted($query)
    {
        return $query->whereNotNull('end_time');
    }

    public function scopeForClient($query, ?int $clientId)
    {
        return $query->when($clientId, function ($query) use ($clientId) {
            $query->where(function ($query) use ($clientId) {
                $query->where('time_entries.client_id', $clientId)
                    ->orWhereHas('project', function ($query) use ($clientId) {
                        $query->where('client_id', $clientId);
                    });
            });
        });
    }

    public function scopeForProject($query, ?int $projectId)
    {
        return $query->when($projectId, fn ($q) => $q->where('project_id', $projectId));
    }

    public function scopeBetweenDates($query, $startDate = null, $endDate = null)
    {
        return $query->when($startDate, fn ($q) => $q->where('start_time', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->where('start_time', '<=', $endDate->endOfDay()));
    }

    public function scopeLatestFirst($query)
    {
        return $query->latest('start_time');
    }

    public function getEffectiveHourlyRate(?Money $fallbackRate = null): ?Money
    {
        $projectRate = null;
        $projectClientRate = null;
        $clientRate = null;

        if ($this->project instanceof Project) {
            $projectRate = $this->project->hourlyRate;

            if ($this->project->relationLoaded('client')) {
                $projectClientRate = $this->project->client->hourlyRate ?? null;
            }
        }

        if ($this->client instanceof Client) {
            $clientRate = $this->client->hourlyRate;
        }

        return $this->hourlyRate
            ?? $projectRate
            ?? $projectClientRate
            ?? $clientRate
            ?? $fallbackRate
            ?? auth()->user()?->hourlyRate;
    }

    public function retainerClient(): ?Client
    {
        $client = $this->project->client ?? $this->client;

        return $client?->monthly_retainer_hours !== null ? $client : null;
    }

    public function calculateBillableEarnings(int $overageSeconds = 0): ?Money
    {
        if (! $this->retainerClient() instanceof Client) {
            return $this->calculateEarnings();
        }

        return $overageSeconds > 0 ? $this->getEffectiveHourlyRate()?->earnings($overageSeconds) : null;
    }

    public function billableHourlyRate(int $overageSeconds = 0): ?Money
    {
        return ! $this->retainerClient() instanceof Client || $overageSeconds > 0 ? $this->getEffectiveHourlyRate() : null;
    }

    public function calculateEarnings(): ?Money
    {
        $rate = $this->getEffectiveHourlyRate();

        if (! $rate instanceof Money || ! $this->duration || $this->duration < 0) {
            return null;
        }

        return $rate->earnings($this->duration);
    }

    protected function formattedDuration(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                if (! $this->duration || $this->duration < 0) {
                    return '0m';
                }

                $hours = intval($this->duration / 3600);
                $minutes = intval(($this->duration % 3600) / 60);

                if ($hours > 0 && $minutes > 0) {
                    return "{$hours}h {$minutes}m";
                }

                if ($hours > 0) {
                    return "{$hours}h";
                }

                return "{$minutes}m";
            }
        );
    }

    protected function hourlyRate(): Attribute
    {
        return Attribute::make(
            get: function (): ?Money {
                if (isset($this->attributes['hourly_rate'])) {
                    return Money::from(json_decode((string) $this->attributes['hourly_rate'], true));
                }

                return null;
            },
            set: function (mixed $value): array {
                if ($value instanceof Money) {
                    return ['hourly_rate' => json_encode($value->toArray())];
                }

                return ['hourly_rate' => null];
            }
        )->withoutObjectCaching();
    }
}
