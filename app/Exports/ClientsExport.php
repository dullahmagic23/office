<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ClientsExport implements FromCollection, WithHeadings
{
    protected $clients;

    public function __construct($clients)
    {
        $this->clients = $clients;
    }

    public function collection()
    {
        return $this->clients->map(function ($client) {
            return [
                'Name' => $client->name,
                'Type' => $client->type,
                'Contact Info' => $client->contact_info,
                'Tags' => $client->tags,
                'Balance' => $client->balance,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Name',
            'Type',
            'Contact Info',
            'Tags',
            'Balance',
        ];
    }
}
