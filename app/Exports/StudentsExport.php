<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Student::with(['gradeLevel', 'section', 'track', 'strand', 'user'])
            ->orderBy('grade_level_id')
            ->orderBy('name');

        // Apply filters
        if (!empty($this->filters['grade_level'])) {
            $query->where('grade_level_id', $this->filters['grade_level']);
        }

        if (!empty($this->filters['section_id'])) {
            $query->where('section_id', $this->filters['section_id']);
        }

        if (!empty($this->filters['track_id'])) {
            $query->where('track_id', $this->filters['track_id']);
        }

        if (!empty($this->filters['strand_id'])) {
            $query->where('strand_id', $this->filters['strand_id']);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'LRN NUMBER',
            'STUDENT NAME',
            'EMAIL ADDRESS',
            'GRADE LEVEL',
            'SECTION',
            'TRACK',
            'STRAND',
            'GENDER',
            'BIRTH DATE',
            'PHONE NUMBER',
            'ADDRESS',
            'ENROLLMENT DATE',
            'STATUS'
        ];
    }

    public function map($student): array
    {
        return [
            $student->lrn_number ?? 'N/A',
            $student->name,
            $student->email,
            $student->gradeLevel->name ?? 'N/A',
            $student->section->name ?? 'N/A',
            $student->track->name ?? 'N/A',
            $student->strand->name ?? 'N/A',
            $this->formatGender($student->sex),
            $student->bdate ? $student->bdate->format('m/d/Y') : 'N/A',
            $student->phone_number ?? 'N/A',
            $student->address ?? 'N/A',
            $student->created_at->format('m/d/Y'),
            'Active'
        ];
    }

    private function formatGender($gender)
    {
        return match($gender) {
            'male' => 'Male',
            'female' => 'Female',
            default => 'N/A'
        };
    }

    public function title(): string
    {
        return 'Students_' . date('Y-m-d');
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'color' => ['rgb' => 'A00028']
                ]
            ],
        ];
    }
}
