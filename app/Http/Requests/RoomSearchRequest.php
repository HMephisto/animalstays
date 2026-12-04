<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RoomSearchRequest extends HomeSearchRequest
{
    protected function failedValidation(Validator $validator): void
    {
        // A GET referrer can contain the same invalid dates and cause a redirect loop.
        $input = array_filter(
            $this->only('tgl_masuk', 'tgl_keluar'),
            static fn ($value) => is_string($value)
        );

        throw new HttpResponseException(
            redirect()->to($this->url() . '#availability')
                ->withErrors($validator)
                ->withInput($input)
        );
    }
}
