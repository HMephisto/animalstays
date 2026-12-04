<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class HomeSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Validate the original GET values, not dates repaired by TrimStrings.
        parse_str($this->server('QUERY_STRING', ''), $query);

        foreach (['tgl_masuk', 'tgl_keluar'] as $field) {
            if (array_key_exists($field, $query)) {
                $this->merge([$field => $query[$field] === '' ? null : $query[$field]]);
            }
        }
    }

    public function rules(): array
    {
        $today = today();
        $latest = $today->copy()->addYear()->format('Y-m-d');
        $checkIn = $this->input('tgl_masuk');
        $checkInHasDateShape = is_string($checkIn)
            && preg_match('/\A[0-9]{4}-[0-9]{2}-[0-9]{2}\z/', $checkIn) === 1;

        return [
            'tgl_masuk' => [
                'bail', 'nullable', 'required_with:tgl_keluar', 'string', 'date_format:Y-m-d',
                'after_or_equal:' . $today->format('Y-m-d'), 'before_or_equal:' . $latest,
            ],
            'tgl_keluar' => [
                'bail', 'nullable', 'required_with:tgl_masuk', 'string', 'date_format:Y-m-d',
                Rule::when($checkInHasDateShape, ['after:tgl_masuk']),
                'before_or_equal:' . $latest,
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'tgl_masuk' => 'check-in date',
            'tgl_keluar' => 'check-out date',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            redirect()->to(route('home') . '#availability')
                ->withErrors($validator)
                ->withInput($this->only('tgl_masuk', 'tgl_keluar'))
        );
    }
}
