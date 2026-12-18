<?php

declare(strict_types=1);

namespace App\Http\Requests;

class UpdateRetainerRequest extends AppFormRequest
{
    public function rules(): array
    {
        return [
            'monthly_retainer_hours' => ['present', 'nullable', 'numeric', 'decimal:0,2', 'min:0.01', 'max:999999.99'],
        ];
    }

    public function messages(): array
    {
        return [
            'monthly_retainer_hours.present' => __('Enter a monthly allowance or leave it blank to remove the retainer.'),
            'monthly_retainer_hours.decimal' => __('Enter the monthly allowance with at most two decimal places.'),
        ];
    }
}
