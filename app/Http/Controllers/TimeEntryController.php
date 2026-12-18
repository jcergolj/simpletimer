<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTimeEntryRequest;
use App\Http\Requests\TimeEntryIndexRequest;
use App\Http\Requests\UpdateTimeEntryRequest;
use App\Models\Client;
use App\Models\Project;
use App\Models\TimeEntry;
use App\ValueObjects\Money;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Jcergolj\InAppNotifications\Facades\InAppNotification;

class TimeEntryController extends Controller
{
    public function index(TimeEntryIndexRequest $request): View
    {
        $timeEntries = TimeEntry::query()
            ->with(['client', 'project.client'])
            ->forClient($request->client_id)
            ->forProject($request->project_id)
            ->betweenDates(
                $request->filled('date_from') ? Carbon::parse($request->date_from) : null,
                $request->filled('date_to') ? Carbon::parse($request->date_to) : null
            )
            ->latestFirst()
            ->paginate(20)
            ->withQueryString();

        redirect()->redirectIfLastPageEmpty($request, $timeEntries);

        $clients = Client::all();

        return view('time-entries.index', ['timeEntries' => $timeEntries, 'clients' => $clients]);
    }

    public function create(): View
    {
        return view('turbo::time-entries.create');
    }

    public function store(StoreTimeEntryRequest $request)
    {
        $validated = $request->validated();

        $duration = null;
        if ($validated['end_time']) {
            $startTime = Carbon::parse($validated['start_time']);
            $endTime = Carbon::parse($validated['end_time']);
            $duration = max(0, $startTime->diffInSeconds($endTime));
        }

        $hourlyRate = Money::fromValidated($validated);

        if (! $hourlyRate instanceof Money) {
            $project = isset($validated['project_id'])
                ? Project::with('client')->find($validated['project_id'])
                : null;
            $client = isset($validated['client_id']) ? Client::find($validated['client_id']) : null;

            $hourlyRate = $this->resolveHourlyRate($project, $client, $request->user()->hourlyRate);
        }

        $timeEntry = TimeEntry::create([
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'duration' => $duration,
            'notes' => $validated['notes'] ?? null,
            'client_id' => $validated['client_id'] ?? null,
            'project_id' => $validated['project_id'] ?? null,
            'hourly_rate' => $hourlyRate,
        ]);

        Log::channel('time-entries')->info('time-entry-created', $timeEntry->toArray());

        InAppNotification::success(__('Time Entry successful created.'));

        return turbo_stream()->reload();
    }

    public function edit(TimeEntry $timeEntry, Request $request): View|RedirectResponse
    {
        $timeEntry->load(['client', 'project.client']);

        if (! $timeEntry->end_time && $request->boolean('is_recent', false)) {
            return to_route('dashboard')
                ->with('error', __('Cannot edit a running time entry from recent list. Please edit it from the timer widget.'));
        }

        return view('turbo::time-entries.edit', ['timeEntry' => $timeEntry, 'is_recent' => $request->boolean('is_recent', false)]);
    }

    public function update(TimeEntry $timeEntry, UpdateTimeEntryRequest $request): RedirectResponse|Response|View
    {
        if (! $timeEntry->end_time && $request->boolean('is_recent', false)) {
            return to_route('dashboard')
                ->with('error', __('Cannot edit a running time entry from recent list. Please edit it from the timer widget.'));
        }

        $validated = $request->validated();
        $retainerTimestamps = $this->resolveRetainerTimestamps($timeEntry, $validated['start_time'], $validated['end_time']);

        $duration = null;
        if ($validated['end_time']) {
            $startTime = Carbon::parse($validated['start_time']);
            $endTime = Carbon::parse($validated['end_time']);
            $duration = max(0, $startTime->diffInSeconds($endTime));
        }

        $hourlyRate = Money::fromValidated($validated);

        if (! $hourlyRate instanceof Money) {
            $project = isset($validated['project_id'])
                ? Project::with('client')->find($validated['project_id'])
                : null;
            $client = isset($validated['client_id']) ? Client::find($validated['client_id']) : null;

            $hourlyRate = $this->resolveHourlyRate($project, $client, $request->user()->hourlyRate);
        }

        $timeEntry->update([
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'duration' => $duration,
            'notes' => $validated['notes'] ?? null,
            'client_id' => $validated['client_id'] ?? null,
            'project_id' => $validated['project_id'] ?? null,
            'hourly_rate' => $hourlyRate,
            ...$retainerTimestamps,
        ]);

        Log::channel('time-entries')->info('time-entry-updated', $timeEntry->fresh()->toArray());

        InAppNotification::success(__('Time Entry successful updated.'));

        if ($request->boolean('is_recent', false)) {
            return to_route('dashboard');
        }

        return turbo_stream()->reload();
    }

    /** @return array{retainer_start_timestamp: ?int, retainer_end_timestamp: ?int} */
    private function resolveRetainerTimestamps(TimeEntry $timeEntry, string $start, string $end): array
    {
        $timestamps = $timeEntry->retainerTimestampsForEdit($start, $end);

        if ($timestamps === null) {
            throw ValidationException::withMessages([
                'end_time' => __('End time must be after start time.'),
            ]);
        }

        $now = now()->getTimestamp();

        if (($timestamps['retainer_start_timestamp'] ?? $now) > $now) {
            throw ValidationException::withMessages([
                'start_time' => __('Start time cannot be in the future.'),
            ]);
        }

        if (($timestamps['retainer_end_timestamp'] ?? $now) > $now) {
            throw ValidationException::withMessages([
                'end_time' => __('End time cannot be in the future.'),
            ]);
        }

        return $timestamps;
    }

    public function destroy(Request $request, TimeEntry $timeEntry): RedirectResponse
    {
        $timeEntry->delete();

        InAppNotification::success(__('Time entry successfully deleted.'));

        if ($request->is_recent) {
            return to_route('dashboard');
        }

        return to_intended_route('time-entries.index');
    }

    private function resolveHourlyRate(?Project $project, ?Client $client, ?Money $fallback): ?Money
    {
        $projectRate = null;
        $projectClientRate = null;

        if ($project instanceof Project) {
            $projectRate = $project->hourlyRate;

            if ($project->relationLoaded('client')) {
                $projectClientRate = $project->client->hourlyRate;
            }
        }

        $clientRate = $client instanceof Client ? $client->hourlyRate : null;

        return $projectRate ?? $projectClientRate ?? $clientRate ?? $fallback;
    }
}
