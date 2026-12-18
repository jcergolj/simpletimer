<?php

declare(strict_types=1);

namespace App\Services;

use Carbon\CarbonInterface;

final class RetainerEntryTimes
{
    public static function recoverLegacyEnd(CarbonInterface $start, CarbonInterface $end, ?int $duration): ?int
    {
        if ($duration === null || $duration <= 0) {
            return null;
        }

        $inferredEnd = $start->getTimestamp() + $duration;

        // Elapsed time recorded with an ambiguous start may itself be wrong.
        if ($end->toImmutable()->setTimestamp($inferredEnd)->toDateTimeString() !== $end->toDateTimeString()
            || self::otherOccurrence($start) !== null) {
            return null;
        }

        return $inferredEnd;
    }

    public static function otherOccurrence(CarbonInterface $time): ?int
    {
        $timestamp = $time->getTimestamp();
        $transitions = $time->getTimezone()->getTransitions($timestamp - 86400, $timestamp + 86400) ?: [];

        foreach ($transitions as $transition) {
            $alternative = $timestamp + $time->getOffset() - $transition['offset'];

            if ($alternative !== $timestamp
                && $time->toImmutable()->setTimestamp($alternative)->toDateTimeString() === $time->toDateTimeString()) {
                return $alternative;
            }
        }

        return null;
    }
}
