<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\Currency;
use App\Models\Project;
use App\Models\TimeEntry;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateTimeEntryRequest extends AppFormRequest
{
    /** @var array{retainer_start_timestamp: ?int, retainer_end_timestamp: ?int} */
    private array $retainerTimestamps;

    public function rules(): array
    {
        $projectRule = Rule::exists(Project::class, 'id');

        if ($this->filled('client_id')) {
            $projectRule->where('client_id', (int) $this->input('client_id'));
        }

        return [
            'start_time' => ['required', 'date', 'before_or_equal:now'],
            'end_time' => ['required', 'date', 'after:start_time', 'before_or_equal:now'],
            'duration' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string'],
            'client_id' => ['nullable', 'exists:clients,id'],
            'project_id' => ['nullable', $projectRule],
            'hourly_rate.amount' => ['nullable', 'numeric', 'min:0', 'max:100000000'],
            'hourly_rate.currency' => ['required_with:hourly_rate.amount', 'string', Rule::enum(Currency::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'start_time.required' => 'Start time is required.',
            'start_time.date' => 'Start time must be a valid date.',
            'end_time.date' => 'End time must be a valid date.',
            'end_time.after' => 'End time must be after start time.',
            'duration.integer' => 'Duration must be a valid number.',
            'duration.min' => 'Duration must be at least 0.',
            'client_id.exists' => 'Selected client does not exist.',
            'project_id.exists' => 'Selected project does not exist.',
            'hourly_rate[amount].numeric' => 'Hourly rate must be a valid number.',
            'hourly_rate[amount].min' => 'Hourly rate must be at least 0.',
            'hourly_rate[currency].required_with' => 'Currency is required when hourly rate is specified.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                /** @var TimeEntry $entry */
                $entry = $this->route('timeEntry');
                $timestamps = $entry->retainerTimestampsForEdit(
                    (string) $this->validated('start_time'),
                    (string) $this->validated('end_time'),
                );

                if ($timestamps === null) {
                    $validator->errors()->add('end_time', __('End time must be after start time.'));

                    return;
                }

                $now = now()->getTimestamp();

                if (($timestamps['retainer_start_timestamp'] ?? $now) > $now) {
                    $validator->errors()->add('start_time', __('Start time cannot be in the future.'));
                }

                if (($timestamps['retainer_end_timestamp'] ?? $now) > $now) {
                    $validator->errors()->add('end_time', __('End time cannot be in the future.'));
                }

                $this->retainerTimestamps = $timestamps;
            },
        ];
    }

    /** @return array{retainer_start_timestamp: ?int, retainer_end_timestamp: ?int} */
    public function retainerTimestamps(): array
    {
        return $this->retainerTimestamps;
    }
}
