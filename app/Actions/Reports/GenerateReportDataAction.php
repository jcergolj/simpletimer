<?php

namespace App\Actions\Reports;

use App\Http\Requests\ReportFilterRequest;
use App\Models\TimeEntry;
use App\Services\ReportAggregationService;
use App\Services\RetainerBalances;
use App\ValueObjects\DateRangeFilter;
use App\ValueObjects\ReportData;

class GenerateReportDataAction
{
    public function __construct(
        protected ReportAggregationService $aggregationService,
        protected RetainerBalances $retainerBalances,
    ) {}

    public function execute(ReportFilterRequest $request): ReportData
    {
        $dateFilter = DateRangeFilter::fromRequest(
            $request->date_range,
            $request->date_from,
            $request->date_to
        );

        $timeEntries = $this->buildQuery($request, $dateFilter)->get();
        $overageByEntry = $this->retainerBalances->billableOverageByEntry($timeEntries, $request->user()->retainerTimezone());

        $totalHours = $this->aggregationService->calculateTotalHours($timeEntries);
        $earningsByCurrency = $this->aggregationService->calculateEarningsByCurrency($timeEntries, $overageByEntry);
        $projectTotals = $this->aggregationService->calculateProjectTotals($timeEntries, $overageByEntry);

        return new ReportData(
            timeEntries: $timeEntries,
            totalHours: $totalHours,
            earningsByCurrency: $earningsByCurrency,
            projectTotals: $projectTotals,
            dateFilter: $dateFilter,
            overageByEntry: $overageByEntry,
        );
    }

    protected function buildQuery(ReportFilterRequest $request, DateRangeFilter $dateFilter)
    {
        return TimeEntry::completed()
            ->with(['client', 'project.client'])
            ->forClient($request->client_id)
            ->forProject($request->project_id)
            ->betweenDates($dateFilter->startDate, $dateFilter->endDate)
            ->latestFirst();
    }
}
