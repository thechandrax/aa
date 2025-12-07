<?php

namespace App\Exports;

use App\Models\Contest;
use App\Services\ModalIndexQuey;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Excel;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ContestsExport implements FromQuery, Responsable, WithColumnFormatting, WithHeadings, WithMapping
{
    use Exportable;

    /**
     * File name used when download is triggered
     */
    private $fileName = 'contests_report.xlsx';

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
        $query = Contest::query()
            ->withCount('participants')
            ->withAvg('participants', 'score')
            ->withAvg('participants', 'time_taken');

        return ModalIndexQuey::globalQuery($query);
    }

    /**
     * @param \App\Models\Contest $contest
     */
    public function map($contest): array
    {
        return [
            $contest->translation?->title ?? 'N/A',
            $contest->participants_count,
            round((float) $contest->participants_avg_score, 2),
            round((float) $contest->participants_avg_time_taken, 2),
            $contest->created_at,
        ];
    }

    public function headings(): array
    {
        return [
            'Contest Title',
            'Participants Count',
            'Average Score',
            'Average Time Taken',
            'Created At',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'F' => NumberFormat::FORMAT_DATE_DDMMYYYY,
        ];
    }
}
