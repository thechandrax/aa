<?php

namespace App\Exports;

use App\Models\UserQuiz;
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

class QuizExport implements FromQuery, Responsable, WithColumnFormatting, WithHeadings, WithMapping
{
    use Exportable;

    /**
     * File name used when download is triggered
     */
    private $fileName = 'user_quizzes.xlsx';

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
        $query = UserQuiz::query()->with(['user', 'quiz']); // adjust relations if needed

        return ModalIndexQuey::globalQuery($query);
    }

    /**
     * @param  \App\Models\UserQuiz  $userQuiz
     */
    public function map($userQuiz): array
    {
        return [
            $userQuiz->id,
            $userQuiz->user->full_name ?? 'N/A',
            $userQuiz->quiz->title ?? 'N/A',
            $userQuiz->score,
            $userQuiz->status?->label() ?? 'Unknown',
            $userQuiz->created_at
            ? Date::dateTimeToExcel($userQuiz->created_at)
            : 'Not Taken',
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'User Name',
            'Quiz Title',
            'Score',
            'Status',
            'Taken At',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'F' => NumberFormat::FORMAT_DATE_DDMMYYYY,
        ];
    }
}
