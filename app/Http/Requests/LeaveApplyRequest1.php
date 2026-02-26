<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class LeaveApplyRequest extends FormRequest
{
    public function authorize()
    {
        return true; // allow
    }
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

    public function rules()
    {
      
        $rules = [
            'leave_type' => 'required',
            'leave_days' => 'required',
            'start_date' => 'required',
            'reason' => 'required|string',

        ];
        if ($this->input('leave_type') == 'Medical Leave') {
            $rules['file'] = 'required|mimes:jpg,jpeg,png,pdf';
        }

        if ($this->input('leave_days') == 'multipledays') {
            $rules['end_date'] = 'required|after_or_equal:start_date';
        }

        if ($this->input('leave_days') == 'halfday') {
            $rules['shift'] = 'required';
        }

        return $rules;
    }
    public function messages()
    {
        return [
            'leave_type.required' => 'The leave type is required.',
            'leave_days.required' => 'The leave duration is required.',
            'start_date.required' => 'The start date is required.',
            'start_date.date_format' => 'The start date must be in dd/mm/yyyy format.',
            'end_date.required_if' => 'The end date is required when leave is for multiple days.',
            'end_date.after_or_equal' => 'The end date must be after or equal to the start date.',
            'shift.required_if' => 'The shift selection is required when leave is half day.',
            'file.required_if' => 'A document is required for Medical Leave.',
            'file.mimes' => 'The document must be a file of type: jpg, jpeg, png, pdf.',
        ];
    }
}
