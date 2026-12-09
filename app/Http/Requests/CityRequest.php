<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $requiredRule = $this->isMethod('patch') ? 'sometimes' : 'required';

        return [
            'province_id' => [
                $requiredRule,
                'integer',
                Rule::exists('provinces', 'id')->whereNull('deleted_at'),
            ],
            'code' => [
                $requiredRule,
                'string',
                'max:10',
                Rule::unique('cities', 'code')->ignore($this->city),
            ],
            'name' => [$requiredRule, 'string', 'max:100'],
        ];
    }
}