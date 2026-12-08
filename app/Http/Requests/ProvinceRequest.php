<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProvinceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $requiredRule = $this->isMethod('patch') ? 'sometimes' : 'required';

        return [
            'code' => [
                $requiredRule,
                'string',
                'max:10',
                Rule::unique('provinces', 'code')->ignore($this->province),
            ],
            'name' => [$requiredRule, 'string', 'max:50'],
        ];
    }
}