<?php

namespace App\Imports;

use App\Models\ProdigyproClient;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

// class ProdigyproClientImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows
// {
//     public $emailsSeen = [];
//     public $duplicates = [];
//     public $importedCount = 0;

//     public function headingRow(): int
//     {
//         return 2; // same as CapitalClientImport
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
//         if (ProdigyproClient::where('email', $email)->exists()) {
//             $this->duplicates[] = $email;
//             return null;
//         }

//         $this->emailsSeen[] = $email;
//         $this->importedCount++;

//         return new ProdigyproClient([
//             'name'      => $row['name'],
//             'email'     => $email,
//             'mobile'    => $row['mobile'],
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

class ProdigyproClientImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows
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
     * Normalize Email BEFORE Validation
     */
    public function prepareForValidation($data, $index)
    {
        if (isset($data['email'])) {

            $email = trim($data['email']);   // Remove spaces

            // Remove trailing dot, leading dot
            $email = ltrim(rtrim($email, "."), ".");

            // Remove spaces around @
            $email = preg_replace('/\s*@\s*/', '@', $email);

            // Remove multiple dots ("john..doe" => "john.doe")
            $email = preg_replace('/\.{2,}/', '.', $email);

            // Make lowercase
            $email = strtolower($email);

            $data['email'] = $email;
        }

        return $data;
    }

    public function model(array $row)
    {
        if (
            empty(trim($row['name'] ?? '')) &&
            empty(trim($row['email'] ?? ''))
            //  &&  empty(trim($row['mobile'] ?? ''))
        ) {
            return null;
        }

        $email = strtolower(trim($row['email'] ?? ''));

        // Skip duplicates inside Excel
        if (in_array($email, $this->emailsSeen)) {
            return null;
        }

        // Check duplicate email + template_id in DB
        $query = ProdigyproClient::where('email', $email);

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

        return new ProdigyproClient([
            'name'        => $row['name'],
            'email'       => $email,
            'mobile'      => $row['mobile'] ?? null,
            'status'      => 0,
            'template_id' => $this->templateId,
        ]);
    }

    public function rules(): array
    {
        return [
            '*.name'   => 'required',
            '*.email'  => 'required|email',
            // '*.mobile' => 'required',
        ];
    }
}


