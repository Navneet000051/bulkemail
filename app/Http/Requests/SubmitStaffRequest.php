<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitStaffRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // dd($this->all());
        return [
            'first_name' => 'required',
            'email' => 'required|email|unique:staffdetails,email',
            'password' => 'required|min:6',
            'mobile' => 'required|digits:10',
            // 'alternate_mobile' => 'required|digits:10',
            // 'gender' => 'required',
            // 'marital_status' => 'required',
            // 'employee_category' => 'required',
            // 'aadharnumber' => 'required',
            // 'pannumber' => 'required',
            // 'dob' => 'required|date_format:d/m/Y',
            // 'address' => 'required',
            // 'country_id' => 'required',
            // 'state_id' => 'required',
            // 'city_id' => 'required',
            // 'pincode' => 'required|digits:6',
            // 'permanentaddress' => 'required',
            // 'pcountry_id' => 'required',
            // 'pstate_id' => 'required',
            // 'pcity_id' => 'required',
            // 'permanent_pincode' => 'required',
            // 'company_id' => 'required',
            // 'department_id' => 'required',
            // 'designation_id' => 'required',
            // 'joindate' => 'required|date_format:d/m/Y',
            // 'role_id' => 'required',
            // 'bankname' => 'required',
            // 'accountnumber' => 'required|digits_between:9,18',
            // 'ifsccode' => 'required|string|regex:/^[A-Z]{4}0[A-Z0-9]{6}$/i',
            // 'bankaddress' => 'required',

            // 'aadhar' => 'required|file|mimes:jpg,jpeg,png,webp,jfif,pdf',
            // 'pancard' => 'required|file|mimes:jpg,jpeg,png,webp,jfif,pdf',
            // 'domicile' => 'required|file|mimes:jpg,jpeg,png,webp,jfif,pdf',
            // 'icon' => 'required|file|mimes:jpg,jpeg,png',
            // 'bankdoc1' => 'required|file|mimes:jpg,jpeg,png,webp,jfif,pdf',
            // 'bankdoc2' => 'required|file|mimes:jpg,jpeg,png,webp,jfif,pdf',

            // 'document_type' => 'required|array',
            // 'certificate' => 'required|array',
            // 'certificate.*' => 'required|file|mimes:jpg,jpeg,png,webp,jfif,pdf',
            // 'document_name' => 'array',
            // 'document_name.*' => 'nullable|string',
        ];
    }
}
