<?php

namespace App\Exports;

use App\Models\Transaction;
use App\Services\ModalIndexQuey;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class TransactionExport implements FromQuery, Responsable, WithColumnFormatting, WithHeadings, WithMapping
{
    use Exportable;

    /**
     * It's required to define the fileName within
     * the export class when making use of Responsable.
     */
    private $fileName = 'transactions.xlsx';

    /**
     * Optional Writer Type
     */
    private $writerType = Excel::XLSX;

    /**
     * Optional headers
     */
    private $headers = [
        'Content-Type' => 'text/csv',
    ];

    public function __construct(
        public ?array $filters
    ) {}

    public function query()
    {
        // Define the query to fetch the users
        $query = Transaction::query()->with(['holder']);

        return ModalIndexQuey::globalQuery($query);
    }

    /**
     * @param  Transaction  $transaction
     */
    public function map($transaction): array
    {
        return [
            $transaction->id,
            $transaction->track,
            $transaction->holder->full_name ?? 'Admin',
            $transaction->type,
            $transaction->amount,
            $transaction->status,
            Date::dateTimeToExcel($transaction->created_at),
        ];
    }

    public function headings(): array
    {
        return [
            'Sr. No.',
            'Tracking Number',
            'User Name',
            'Type',
            'Amount',
            'Status',
            'Date',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'G' => NumberFormat::FORMAT_DATE_DDMMYYYY,
        ];
    }
}
