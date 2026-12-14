<?php

declare(strict_types=1);

namespace Tests\Unit\Database\Migrations;

use App\Models\TimeEntry;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TimeEntryLoadingIndexesTest extends TestCase
{
    #[Test]
    public function time_entry_dates_are_indexed_for_dashboard_and_list_queries(): void
    {
        TimeEntry::factory()->create();

        $this->assertTrue(Schema::hasIndex('time_entries', ['start_time']));

        $this->assertTrue(Schema::hasIndex('time_entries', ['end_time']));
    }
}
