<?php

declare(strict_types=1);

namespace App\Http\Requests;

class StoreClientRequest extends SaveClientRequest
{
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'name' => ['required', 'string', 'max:255', 'min:3'],
        ];
    }
}
