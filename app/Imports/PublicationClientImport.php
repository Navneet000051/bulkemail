<?php

namespace App\Imports;

use App\Models\PublicationClient;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

// class PublicationClientImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows
// {
//     public $emailsSeen = [];
//     public $duplicates = [];
//     public $importedCount = 0;

//     public function headingRow(): int
//     {
//         return 2;
//     }

//     public function model(array $row)
//     {
//         if (
//             empty(trim($row['name'] ?? '')) &&
//             empty(trim($row['email'] ?? '')) &&
//             empty(trim($row['mobile'] ?? '')) &&
//             empty(trim($row['financialyear'] ?? ''))
//         ) {
//             return null;
//         }

//         $email = strtolower(trim($row['email'] ?? ''));

//         // Skip duplicate inside Excel
//         if (in_array($email, $this->emailsSeen)) {
//             return null;
//         }

//         // Skip if already exists in DB
//         if (PublicationClient::where('email', $email)->exists()) {
//             $this->duplicates[] = $email;
//             return null;
//         }

//         $this->emailsSeen[] = $email;
//         $this->importedCount++;

//         return new PublicationClient([
//             'name'      => $row['name'],
//             'email'     => $email,
//             'mobile'    => $row['mobile'],
//             'pcname'        => $row['pcname'] ?? null,
//             'pmname'        => $row['pmname'] ?? null,
//             'financialyear' => $row['financialyear'],
//             'status'        => 0,
//         ]);
//     }

//     public function rules(): array
//     {
//         return [
//             '*.name'      => 'required',
//             '*.email'     => 'required|email',
//             '*.mobile'    => 'required',
//             '*.financialyear' => 'required',
//         ];
//     }
// }

class PublicationClientImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows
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
     * Clean email BEFORE validation
     */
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
        // financialyear removed, mobile not required
        if (
            empty(trim($row['name'] ?? '')) &&
            empty(trim($row['email'] ?? ''))
        ) {
            return null;
        }

        $email = strtolower(trim($row['email'] ?? ''));

        // Skip duplicate inside Excel
        if (in_array($email, $this->emailsSeen)) {
            return null;
        }

        // Duplicate check using email + template_id
        $query = PublicationClient::where('email', $email);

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

        return new PublicationClient([
            'name'        => $row['name'],
            'email'       => $email,
            'mobile'      => $row['mobile'] ?? null,   // keeping column but optional
            'pcname'      => $row['pcname'] ?? null,
            'pmname'      => $row['pmname'] ?? null,
            'status'      => 0,
            'template_id' => $this->templateId,
        ]);
    }

    public function rules(): array
    {
        return [
            '*.name'  => 'required',
            '*.email' => 'required|email',
            // mobile not required or validated
        ];
    }
}

