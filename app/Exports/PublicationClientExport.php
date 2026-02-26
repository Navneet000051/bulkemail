<?php

namespace App\Exports;

use App\Models\PublicationClient;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PublicationClientExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return PublicationClient::select("name", "email", "mobile", "pmname", "pcname", "template_id", "status")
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
        return ["Name", "Email", "Mobile", "PM Name", "PC Name", "Template ID", "Status"];
    }
}
