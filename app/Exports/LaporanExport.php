<?php

namespace App\Exports;

use App\Models\Laporan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanExport implements FromCollection, WithHeadings, WithMapping
{
    protected $laporans;

    public function __construct($laporans)
    {
        $this->laporans = $laporans;
    }

    public function collection()
    {
        return $this->laporans;
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Nama Mahasiswa',
            'Kegiatan',
            'Keterangan',
            'File Lampiran',
            'Status',
            'Feedback'
        ];
    }

    public function map($laporan): array
    {
        static $no = 1;
        
        return [
            $no++,
            $laporan->tanggal,
            $laporan->user->name,
            $laporan->kegiatan,
            $laporan->keterangan ?? '-',
            $laporan->file_name ?? 'Tidak ada',
            ucfirst($laporan->status ?? 'pending'),
            $laporan->feedback ?? '-'
        ];
    }
}