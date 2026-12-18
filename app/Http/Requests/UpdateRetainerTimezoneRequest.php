<?php

declare(strict_types=1);

namespace App\Http\Requests;

class UpdateRetainerTimezoneRequest extends AppFormRequest
{
    public function rules(): array
    {
        return [
            'retainer_timezone' => ['present', 'nullable', 'string', 'timezone'],
        ];
    }

    public function messages(): array
    {
        return [
            'retainer_timezone.present' => __('Choose a timezone or use the installation default.'),
            'retainer_timezone.timezone' => __('Choose a valid timezone for retainer resets.'),
        ];
    }
}
