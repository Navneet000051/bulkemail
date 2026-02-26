<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class UpdateLeaveApplyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation()
    {
        if ($this->start_date) {
            $this->merge([
                'start_date' => $this->convertToYmd($this->start_date),
            ]);
        }

        if ($this->end_date) {
            $this->merge([
                'end_date' => $this->convertToYmd($this->end_date),
            ]);
        }
    }

    /**
     * Convert date from d/m/Y to Y-m-d.
     */
    private function convertToYmd($date)
    {
        try {
            return Carbon::createFromFormat('d/m/Y', $date)->format('Y-m-d');
        } catch (\Exception $e) {
            return $date; // fallback in case of invalid format
        }
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules()
    {
        $rules = [
            'leave_type' => 'required',
            'leave_days' => 'required',
            'start_date' => 'required|date',
            'reason' => 'required|string|max:255',
        ];

        if ($this->input('leave_days') == 'multipledays') {
            $rules['end_date'] = 'required|date|after_or_equal:start_date';
        }

        if ($this->input('leave_days') == 'halfday') {
            $rules['shift'] = 'required';
        }

        return $rules;
    }

    /**
     * Custom validation error messages.
     */
    public function messages()
    {
        return [
            'leave_type.required' => 'The leave type is required.',
            'leave_days.required' => 'The leave duration is required.',
            'start_date.required' => 'The start date is required.',
            'start_date.date' => 'The start date must be a valid date.',
            'end_date.required' => 'The end date is required for multiple days leave.',
            'end_date.date' => 'The end date must be a valid date.',
            'end_date.after_or_equal' => 'The end date must be after or equal to the start date.',
            'shift.required' => 'The shift selection is required for half day leave.',
        ];
    }
}
