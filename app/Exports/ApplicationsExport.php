<?php

namespace App\Exports;

use App\Models\Application;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ApplicationsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $jobId;

    public function __construct($jobId = null)
    {
        $this->jobId = $jobId;
    }

    public function collection()
    {
        $query = Application::with(['user', 'job']);

        if ($this->jobId) {
            $query->where('job_id', $this->jobId);
        }

        return $query->get();
    }

    public function map($application): array
    {
        return [
            $application->id,
            $application->user->name ?? '-',
            $application->user->email ?? '-',
            $application->job->title ?? '-',
            $application->status ?? '-',
            $application->cv ? asset('storage/' . $application->cv) : '-',
            $application->created_at ? $application->created_at->format('Y-m-d H:i') : '-',
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Pelamar',
            'Email',
            'Lowongan',
            'Status',
            'Link CV',
            'Tanggal Lamar',
        ];
    }
}