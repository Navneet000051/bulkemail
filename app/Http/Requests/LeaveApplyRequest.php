<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\LeaveApply;
use App\Models\LeaveQuota;

class LeaveApplyRequest extends FormRequest
{
    public function authorize()
    {
        return true;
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

    private function convertToYmd($date)
    {
        try {
            return Carbon::createFromFormat('d/m/Y', $date)->format('Y-m-d');
        } catch (\Exception $e) {
            return $date;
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

        if ($this->input('leave_type') === 'Medical Leave') {
            $rules['file'] = 'required|mimes:jpg,jpeg,png,pdf';
        }

        if ($this->input('leave_days') === 'multipledays') {
            $rules['end_date'] = 'required|after_or_equal:start_date';
        }

        if ($this->input('leave_days') === 'halfday') {
            $rules['shift'] = 'required';
        }

        return $rules;
    }



public function withValidator(\Illuminate\Validation\Validator $validator)
{
    $validator->after(function ($validator) {
        if (!$this->leave_type) return;

        $userId = Auth::id();
        $startOfYear = now()->copy()->startOfYear(); // or use financial year logic
        $today = now();

        // 1. Fetch the quota for selected leave type
        $quota = LeaveQuota::where('leavetype', $this->leave_type)->value('duration');
        if (is_null($quota)) return; // no quota found, skip

        // 2. Calculate user's used leaves for the current year for this type
        $usedDays = 0;
        $leaves = \App\Models\LeaveApply::where('staff_id', $userId)
            ->where('leave_type', $this->leave_type)
            ->whereBetween('start_date', [$startOfYear, $today])
            ->get();

        foreach ($leaves as $leave) {
            if ($leave->leave_days === 'halfday') {
                $usedDays += 0.5;
            } elseif ($leave->leave_days === 'multipledays') {
                $start = \Carbon\Carbon::parse($leave->start_date);
                $end = \Carbon\Carbon::parse($leave->end_date);
                $usedDays += $start->diffInDays($end) + 1;
            } else {
                $usedDays += 1;
            }
        }

        // 3. Calculate requested leave days
        $requestedDays = 0;
        if ($this->leave_days === 'halfday') {
            $requestedDays = 0.5;
        } elseif ($this->leave_days === 'multipledays' && $this->start_date && $this->end_date) {
            $start = \Carbon\Carbon::parse($this->start_date);
            $end = \Carbon\Carbon::parse($this->end_date);
            $requestedDays = $start->diffInDays($end) + 1;
        } else {
            $requestedDays = 1;
        }

        // 4. Check if exceeds
        if (($usedDays + $requestedDays) > $quota) {
            $validator->errors()->add('leave_type', "You have exceeded your {$this->leave_type} quota. Used: {$usedDays}, Requested: {$requestedDays}, Limit: {$quota}");
        }
    });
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
