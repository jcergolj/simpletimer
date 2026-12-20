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
            'monthly_retainer_hours' => [
                Rule::requiredIf(fn (): bool => $this->boolean('bill_retainer_overage')),
                'nullable', 'numeric', 'decimal:0,2', 'min:0.01', 'max:999999.99',
            ],
            'bill_retainer_overage' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'monthly_retainer_hours.decimal' => __('Enter the monthly allowance with at most two decimal places.'),
            'monthly_retainer_hours.required' => __('Enter a monthly allowance to bill overage.'),
            'monthly_retainer_hours.min' => __('Enter a monthly allowance of at least 0.01 hours.'),
        ];
    }

    /** @return array{name: string, hourly_rate: Money|null, monthly_retainer_hours?: string|float|int|null, bill_retainer_overage?: bool} */
    public function clientAttributes(): array
    {
        $validated = $this->validated();
        $attributes = [
            'name' => $validated['name'],
            'hourly_rate' => Money::fromValidated($validated),
        ];

        if (array_key_exists('monthly_retainer_hours', $validated)) {
            $attributes['monthly_retainer_hours'] = $validated['monthly_retainer_hours'];
        }

        if (array_key_exists('bill_retainer_overage', $validated)) {
            $attributes['bill_retainer_overage'] = $this->boolean('bill_retainer_overage');
        }

        return $attributes;
    }
}
