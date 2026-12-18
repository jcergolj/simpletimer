<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\Currency;
use App\ValueObjects\Money;
use Illuminate\Validation\Rule;

abstract class SaveClientRequest extends AppFormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'hourly_rate.amount' => ['nullable', 'numeric', 'min:0', 'max:100000000'],
            'hourly_rate.currency' => ['required_with:hourly_rate.amount', 'string', Rule::enum(Currency::class)],
            'retainer_enabled' => ['sometimes', 'boolean'],
            'monthly_retainer_hours' => [
                Rule::excludeIf(! $this->boolean('retainer_enabled')),
                'required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:999999.99',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'monthly_retainer_hours.required' => __('Enter the monthly allowance when the retainer is enabled.'),
            'monthly_retainer_hours.decimal' => __('Enter the monthly allowance with at most two decimal places.'),
        ];
    }

    /** @return array{name: string, hourly_rate: Money|null, monthly_retainer_hours?: string|float|int|null} */
    public function clientAttributes(): array
    {
        $validated = $this->validated();
        $attributes = [
            'name' => $validated['name'],
            'hourly_rate' => Money::fromValidated($validated),
        ];

        if (array_key_exists('retainer_enabled', $validated)) {
            $attributes['monthly_retainer_hours'] = $validated['monthly_retainer_hours'] ?? null;
        }

        return $attributes;
    }
}
