<?php

namespace App\Exports;

use App\Models\Section;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SectionsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Section::with(['gradeLevel', 'adviser', 'students'])
            ->orderBy('grade_level_id')
            ->orderBy('name')
            ->get();
    }

    public function headings(): array
    {
        return [
            'SECTION NAME',
            'SECTION CODE',
            'GRADE LEVEL',
            'ADVISER',
            'STUDENT COUNT',
            'ROOM'
        ];
    }

    public function map($section): array
    {
        return [
            $section->name,
            $section->code,
            $section->gradeLevel->name,
            $section->adviser->name ?? 'No Adviser',
            $section->students_count ?? $section->students->count(),
            $section->room ?? 'N/A'
        ];
    }
}
