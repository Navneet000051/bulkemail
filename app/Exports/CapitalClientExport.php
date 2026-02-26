<?php

namespace App\Exports;

use App\Models\CapitalClient;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CapitalClientExport implements FromCollection, WithHeadings
{
   public function collection()
{
    return CapitalClient::select("name", "email", "mobile", "rmname", "template_id", "status")
        ->whereNotNull('template_id')
        ->get()
        ->map(function($item){
            $statusText = [
                1 => 'Active',
                2 => 'Fake',
            ];

            $item->status = $statusText[$item->status] ?? 'Unknown';
            return $item;
        });
}

    public function headings(): array
    {
        return ["Name", "Email", "Mobile", "RM Name", "Template ID", "Status"];
    }
}
