<?php

namespace App\Exports;

use App\Models\Withdraw;
use App\Services\ModalIndexQuey;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Support\Number;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class WithdrawExport implements FromQuery, Responsable, WithColumnFormatting, WithHeadings, WithMapping
{
    use Exportable;

    /**
     * It's required to define the fileName within
     * the export class when making use of Responsable.
     */
    private $fileName = 'withdrawExport.xlsx';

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
        $query = Withdraw::query()->with(['user:id,first_name,last_name,username,email', 'withdrawMethod:id,name']);

        return ModalIndexQuey::globalQuery($query);
    }

    /**
     * @param  Withdraw  $withdraw
     */
    public function map($withdraw): array
    {
        return [
            $withdraw->user->full_name.'<br>'.$withdraw->user->username,
            $withdraw->track,
            $withdraw->user->full_name,
            amountWithSymbol(Number::format($withdraw->amount + $withdraw->charge)),
            $withdraw->coins,
            $withdraw->status->label(),
            Date::dateTimeToExcel($withdraw->created_at),
        ];
    }

    public function headings(): array
    {
        return [
            'User|ID',
            'Tracking Number',
            'Amount',
            'Coins',
            'Status',
            'Date',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'F' => NumberFormat::FORMAT_DATE_DDMMYYYY,
        ];
    }
}
