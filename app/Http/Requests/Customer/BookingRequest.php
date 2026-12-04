<?php

namespace App\Http\Requests\Customer;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\Validator;

class BookingRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if ($this->isMethod('get') && $this->query->count() === 0) {
            $draft = $this->session()->get('customer.booking_draft', []);
            if (is_array($draft)) {
                $this->merge(array_intersect_key($draft, array_flip(['room_id', 'pet_id', 'tgl_masuk', 'tgl_keluar'])));
            }
        }
    }

    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->role === 'customer';
    }

    public function rules(): array
    {
        $required = $this->isMethod('post') ? 'required' : 'nullable';

        return [
            'room_id' => [$required, 'integer', Rule::exists('rooms', 'id')],
            'pet_id' => [$required, 'integer', Rule::exists('pets', 'id')->where('user_id', $this->user()->id)],
            'tgl_masuk' => [$required, 'required_with:tgl_keluar', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:'.today()->addYear()->toDateString()],
            'tgl_keluar' => [$required, 'required_with:tgl_masuk', 'date_format:Y-m-d', 'after:tgl_masuk', 'before_or_equal:'.today()->addYear()->toDateString()],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (! $validator->errors()->has('tgl_masuk') && ! $validator->errors()->has('tgl_keluar')
                && $this->filled('tgl_masuk') && $this->filled('tgl_keluar')
                && Carbon::parse($this->input('tgl_masuk'))->diffInDays(Carbon::parse($this->input('tgl_keluar'))) > 365) {
                $validator->errors()->add('tgl_keluar', 'A stay cannot be longer than 365 nights.');
            }
        });
    }

    protected function getRedirectUrl(): string
    {
        return route('bookings.create');
    }

    protected function failedValidation(Validator $validator): void
    {
        // A saved draft may expire or reference a pet that has since been removed.
        if ($this->isMethod('get')) {
            $this->session()->forget('customer.booking_draft');
        }
        parent::failedValidation($validator);
    }

    public function attributes(): array
    {
        return ['room_id' => 'room', 'pet_id' => 'pet', 'tgl_masuk' => 'check-in date', 'tgl_keluar' => 'check-out date', 'catatan' => 'care notes'];
    }
}
