<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'national_id' => [
                'required',
                'string',
                'max:30',
                Rule::unique('users', 'national_id')->ignore($this->user()?->id),
            ],
            'phone' => ['required', 'string', 'max:30'],
            'birth_date' => ['required', 'date', 'before:today'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'has_disability' => ['required', Rule::in(['yes', 'no'])],
            'disability_type' => [
                'nullable',
                'string',
                'max:255',
                'required_if:has_disability,yes',
            ],
            'shelter_center_name' => ['required', 'string', 'max:255'],
            'detailed_address' => ['required', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'national_id.unique' => 'رقم الهوية مستخدم مسبقاً.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'full_name' => 'الاسم الرباعي',
            'national_id' => 'رقم الهوية',
            'phone' => 'رقم الجوال',
            'birth_date' => 'تاريخ الميلاد',
            'gender' => 'الجنس',
            'has_disability' => 'حالة الإعاقة',
            'disability_type' => 'نوع الإعاقة',
            'shelter_center_name' => 'اسم مركز الإيواء',
            'detailed_address' => 'العنوان بالتفصيل',
        ];
    }
}
