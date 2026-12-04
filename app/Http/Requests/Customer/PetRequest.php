<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PetRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        if ($user === null) {
            return false;
        }
        $petId = $this->route('pet');
        if ($petId !== null) {
            $user->pets()->findOrFail($petId);
        }
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'jenis' => [
                'required',
                'string',
                Rule::in(['kucing', 'anjing']),
            ],
            'ras' => ['nullable', 'string', 'max:255'],
            'jenis_kelamin' => [
                'nullable',
                'string',
                Rule::in(['jantan', 'betina']),
            ],
            'tgl_lahir' => [
                'nullable',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],
            'berat' => [
                'nullable',
                'numeric',
                'decimal:0,2',
                'min:0.01',
                'max:999.99',
            ],
            'catatan' => ['nullable', 'string', 'max:5000'],
            'user_id' => ['prohibited'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'pet name',
            'jenis' => 'animal type',
            'ras' => 'breed',
            'jenis_kelamin' => 'sex',
            'tgl_lahir' => 'date of birth',
            'berat' => 'weight',
            'catatan' => 'care notes',
            'user_id' => 'owner',
        ];
    }
    public function messages(): array
    {
        return [
            'nama.required' => 'Please enter your pet’s name.',
            'jenis.required' => 'Please select an animal type.',
            'jenis.in' => 'Please select Cat or Dog.',
            'jenis_kelamin.in' => 'Please select Male or Female.',
            'tgl_lahir.date_format' => 'Please enter a valid date of birth.',
            'tgl_lahir.before_or_equal' => 'The date of birth cannot be in the future.',
            'berat.numeric' => 'Please enter a valid weight.',
            'berat.decimal' => 'Weight may contain up to two decimal places.',
            'berat.min' => 'Weight must be greater than zero.',
            'berat.max' => 'Weight must not exceed 999.99 kg.',
            'catatan.max' => 'Care notes must not exceed 5,000 characters.',
            'user_id.prohibited' => 'The pet owner cannot be selected.',
        ];
    }
}
