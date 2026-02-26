<?php

namespace App\Imports;

use App\Models\CapitalClient;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class CapitalClientImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows
{
    public $emailsSeen = [];
    public $duplicates = [];
    public $importedCount = 0;

    protected $templateId;

    public function __construct($templateId = null)
    {
        $this->templateId = $templateId;
    }

    public function headingRow(): int
    {
        return 2;
    }

    /**
     * Clean email & mobile BEFORE validation
     */
    public function prepareForValidation($data, $index)
    {
        // --- Clean Email ---
        if (isset($data['email'])) {

            $email = trim($data['email']);                  
            $email = ltrim(rtrim($email, "."), ".");        
            $email = preg_replace('/\s*@\s*/', '@', $email);
            $email = preg_replace('/\.{2,}/', '.', $email);  
            $email = strtolower($email);

            $data['email'] = $email;
        }

        // --- Clean Mobile ---
        if (isset($data['mobile'])) {

            $mobile = trim($data['mobile']);
            $mobile = preg_replace('/[^0-9]/', '', $mobile);

            if (str_starts_with($mobile, "91") && strlen($mobile) > 10) {
                $mobile = substr($mobile, -10);
            }

            $data['mobile'] = $mobile;
        }

        return $data;
    }

    public function model(array $row)
    {
        // skip empty rows (financialyear removed)
        if (
            empty(trim($row['name'] ?? '')) &&
            empty(trim($row['email'] ?? ''))
            //  && empty(trim($row['mobile'] ?? ''))
        ) {
            return null;
        }

        $email = strtolower(trim($row['email'] ?? ''));

        // Skip duplicate inside Excel
        if (in_array($email, $this->emailsSeen)) {
            return null;
        }

        // Duplicate check inside DB based on email + template_id
        $query = CapitalClient::where('email', $email);

        if ($this->templateId !== null) {
            $exists = $query->where('template_id', $this->templateId)->exists();
        } else {
            $exists = $query->whereNull('template_id')->exists();
        }

        if ($exists) {
            $this->duplicates[] = $email;
            return null;
        }

        $this->emailsSeen[] = $email;
        $this->importedCount++;

        return new CapitalClient([
            'name'        => $row['name'],
            'email'       => $email,
            'mobile'      => $row['mobile'] ?? null,
            'rmname'      => $row['rmname'] ?? null,
            'status'      => 0,
            'template_id' => $this->templateId,
        ]);
    }

    public function rules(): array
    {
        return [
            '*.name'   => 'required',
            '*.email'  => 'required|email',
            // '*.mobile' => 'required|digits:10',
        ];
    }
}
