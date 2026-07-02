<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'national_id' => ['required', 'string', 'max:30', 'unique:users,national_id'],
            'phone' => ['required', 'string', 'max:30'],
            'birth_date' => ['required', 'date', 'before:today'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'has_disability' => ['required', Rule::in(['yes', 'no'])],
            'disability_type' => [
                'nullable',
                'required_if:has_disability,yes',
                Rule::in(['visual', 'physical', 'hearing']),
            ],
            'shelter_center_name' => ['required', 'string', 'max:255'],
            'detailed_address' => ['required', 'string', 'max:1000'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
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
            'password' => 'كلمة السر',
        ];
    }
}
