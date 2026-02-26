<?php

namespace App\Imports;

use App\Models\CapitalClient;
use App\Models\ProdigyProNewsletter;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class ProdigyProNewsletterImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows
{
    public $emailsSeen = [];
    public $duplicates = [];
    public $importedCount = 0;

    protected $templateId;

    // ✅ Optional constructor if you want to pass template_id dynamically
    public function __construct($templateId = null)
    {
        $this->templateId = $templateId;
    }

    public function headingRow(): int
    {
        return 2;
    }
      public function prepareForValidation($data, $index)
    {
        // Clean Email
        if (isset($data['email'])) {

            $email = trim($data['email']); 
            $email = ltrim(rtrim($email, "."), ".");   // remove trailing / leading dot
            $email = preg_replace('/\s*@\s*/', '@', $email);
            $email = preg_replace('/\.{2,}/', '.', $email);
            $email = strtolower($email);

            $data['email'] = $email;
        }

        // Clean Mobile
        if (isset($data['mobile'])) {

            $mobile = trim($data['mobile']);
            $mobile = preg_replace('/[^0-9]/', '', $mobile);

            // Remove country code if present
            if (str_starts_with($mobile, "91") && strlen($mobile) > 10) {
                $mobile = substr($mobile, -10);
            }

            $data['mobile'] = $mobile;
        }

        return $data;
    }

    public function model(array $row)
    {
        if (
            empty(trim($row['name'] ?? '')) &&
            empty(trim($row['email'] ?? ''))
            //  &&empty(trim($row['mobile'] ?? '')) 
            // && empty(trim($row['financialyear'] ?? ''))
        ) {
            return null;
        }

        $email = strtolower(trim($row['email'] ?? ''));

        // Skip duplicate inside Excel
        if (in_array($email, $this->emailsSeen)) {
            return null;
        }

        // ✅ Check for duplicates based on email and template_id
        $query = ProdigyProNewsletter::where('email', $email);

        if (!is_null($this->templateId)) {
            // If template_id is provided, check duplicates for same template_id
            $exists = $query->where('template_id', $this->templateId)->exists();
        } else {
            // If template_id is null, only check if any existing record has template_id null
            $exists = $query->whereNull('template_id')->exists();
        }

        if ($exists) {
            $this->duplicates[] = $email;
            return null;
        }

        $this->emailsSeen[] = $email;
        $this->importedCount++;

        return new ProdigyProNewsletter([
            'name'          => $row['name'],
            'email'         => $email,
            'mobile'        => $row['mobile'] ?? null,
            'rmname'        => $row['rmname'] ?? null,
            // 'financialyear' => $row['financialyear'],
            'status'        => 0,
            'template_id'   => $this->templateId, // save template_id if passed
        ]);
    }

    public function rules(): array
    {
        return [
            '*.name'          => 'required',
            '*.email'         => 'required|email',
            // '*.mobile'        => 'required',
            // '*.financialyear' => 'required',
        ];
    }
}
