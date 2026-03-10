<?php

namespace App\Exports;

use App\Models\Teacher;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TeachersExport implements FromCollection, WithHeadings, WithMapping
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Teacher::with(['user', 'subjects', 'advisedSections'])
            ->orderBy('name');

        // Apply filters
        if (!empty($this->filters['has_subjects'])) {
            if ($this->filters['has_subjects'] == '1') {
                $query->whereHas('subjects');
            } else {
                $query->whereDoesntHave('subjects');
            }
        }

        if (!empty($this->filters['has_sections'])) {
            if ($this->filters['has_sections'] == '1') {
                $query->whereHas('advisedSections');
            } else {
                $query->whereDoesntHave('advisedSections');
            }
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'TEACHER ID',
            'NAME',
            'EMAIL',
            'PHONE NUMBER',
            'SUBJECTS COUNT',
            'ADVISORY CLASSES',
            'ASSIGNED SUBJECTS'
        ];
    }

    public function map($teacher): array
    {
        return [
            $teacher->teacher_id,
            $teacher->name,
            $teacher->email,
            $teacher->phone_number,
            $teacher->subjects->count(),
            $teacher->advisedSections->pluck('name')->join(', ') ?: 'None',
            $teacher->subjects->pluck('subject_name')->join(', ') ?: 'None'
        ];
    }
}
