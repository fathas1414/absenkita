<?php

namespace App\Exports;

use App\Models\Attendance;
use App\Models\Event;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

// Export rekap presensi satu kegiatan ke file .xlsx (SAK)
class AttendanceExport extends DefaultValueBinder implements FromCollection, WithHeadings, WithMapping, WithTitle, ShouldAutoSize, WithStyles, WithCustomValueBinder
{
    // Penghitung nomor urut baris
    private int $no = 0;

    public function __construct(private Event $event)
    {
    }

    // Data: semua presensi kegiatan ini, urut dari yang paling awal hadir
    public function collection(): Collection
    {
        return $this->event->attendances()
            ->with('user')
            ->oldest()
            ->get();
    }

    // Kolom C (NIM / NIK) selalu disimpan sebagai teks supaya angka panjang
    // tidak berubah menjadi 2,55151E+14 dan tidak kehilangan digit di Excel
    public function bindValue(Cell $cell, $value): bool
    {
        if ($cell->getColumn() === 'C' && $cell->getRow() > 1) {
            $cell->setValueExplicit((string) $value, DataType::TYPE_STRING);

            return true;
        }

        return parent::bindValue($cell, $value);
    }

    // Judul kolom di baris pertama
    public function headings(): array
    {
        return ['No', 'Nama', 'NIM / NIK', 'Email', 'Tanggal Hadir', 'Jam Hadir (WIB)', 'Status'];
    }

    // Mengubah 1 data presensi menjadi 1 baris Excel
    public function map($attendance): array
    {
        /** @var Attendance $attendance */
        $waktu = $attendance->created_at->copy()->timezone('Asia/Jakarta');

        return [
            ++$this->no,
            $attendance->user->name ?? '-',
            $attendance->user->nim_or_nik ?? '-',
            $attendance->user->email ?? '-',
            $waktu->format('d/m/Y'),
            $waktu->format('H:i:s'),
            ucfirst($attendance->status ?? 'hadir'),
        ];
    }

    // Nama sheet (tab) di Excel; Excel membatasi 31 karakter dan melarang beberapa simbol
    public function title(): string
    {
        $judul = preg_replace('/[\\\\\/\?\*\[\]:]/', ' ', $this->event->nama_kegiatan);

        return mb_substr($judul, 0, 31);
    }

    // Baris judul dibuat tebal dengan latar hijau (senada tema aplikasi)
    public function styles(Worksheet $sheet): array
    {
        $sheet->getStyle('A1:G1')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFD1FAE5');

        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}