<?php

namespace App\Exports;

use App\Models\Pendaftar;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PendaftarExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return Pendaftar::select(
            'nim', 
            'nama_lengkap', 
            'tempat_lahir', 
            'tanggal_lahir',
            'jenis_kelamin', 
            'no_telp', 
            'alamat',
            'hobi',
            'fakultas_pilihan', 
            'prodi_pilihan', 
            'waktu_pendaftaran'
        )->get();
    }

    public function headings(): array
    {
        return [
            'NIM',
            'Nama Lengkap',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Gender',
            'No. Telepon',
            'Alamat',
            'Hobi',
            'Fakultas',
            'Program Studi',
            'Waktu Daftar',
        ];
    }

    // Styling agar header tebal (opsional)
    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true]],
        ];
    }
}