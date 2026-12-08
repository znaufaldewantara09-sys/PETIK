<?php

namespace App\Exports;

use App\Models\UserPlant;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class UserPlantsExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    ShouldAutoSize
{
    private int $rowNumber = 0;

    public function __construct(
        private ?string $startDate = null,
        private ?string $endDate = null,
        private ?string $status = null,
    ) {}

    // Mengambil data tanaman seluruh siswa
    public function collection(): Collection
    {
        return UserPlant::with([
            'user',
            'plant.category',
            'careLogs',
            'growthLogs',
            'harvestLogs',
        ])
            ->when(
                $this->startDate,
                fn($q) =>
                $q->whereDate('planting_date', '>=', $this->startDate)
            )
            ->when(
                $this->endDate,
                fn($q) =>
                $q->whereDate('planting_date', '<=', $this->endDate)
            )
            ->when(
                $this->status,
                fn($q) =>
                $q->where('status', $this->status)
            )
            ->latest()
            ->get();
    }

    // Judul kolom Excel
    public function headings(): array
    {
        return [
            'No',
            'Nama Siswa',
            'Nama Pot / Tanaman',
            'Varietas',
            'Kategori',
            'Media Tanam',
            'Tanggal Tanam',
            'Status Fase',
            'Total Perawatan',
            'Total Pengukuran',
            'Hasil Panen',
            'Akurasi Panen',
        ];
    }

    // Memetakan data ke kolom Excel
    public function map($userPlant): array
    {
        $this->rowNumber++;

        $lastHarvest = $userPlant->harvestLogs->last();

        return [
            $this->rowNumber,
            $userPlant->user->name ?? '-',
            $userPlant->custom_name ?? '-',
            $userPlant->plant->name ?? '-',
            $userPlant->plant->category->name ?? '-',
            $userPlant->planting_medium ?? '-',

            $userPlant->planting_date
                ? $userPlant->planting_date->format('d-m-Y')
                : '-',

            $userPlant->status ?? '-',
            $userPlant->careLogs->count(),
            $userPlant->growthLogs->count(),

            $lastHarvest
                ? "{$lastHarvest->yield_quantity} {$lastHarvest->unit} ({$lastHarvest->quality_rating})"
                : 'Belum panen',

            $lastHarvest
                ? ($lastHarvest->harvest_accuracy ?? '-')
                : '-',
        ];
    }

    // Mengatur tampilan Excel
    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();

        // Header berwarna hijau tua
        $sheet->getStyle('A1:L1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],

            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => '365B2D',
                ],
            ],

            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
        ]);

        // Mengatur tinggi header
        $sheet->getRowDimension(1)->setRowHeight(30);

        // Border seluruh tabel
        $sheet->getStyle("A1:L{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => [
                        'rgb' => 'D9E2D3',
                    ],
                ],
            ],

            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
        ]);

        // Warna baris selang-seling
        for ($row = 2; $row <= $lastRow; $row++) {

            if ($row % 2 == 0) {
                $sheet->getStyle("A{$row}:L{$row}")
                    ->applyFromArray([
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => [
                                'rgb' => 'F1F6ED',
                            ],
                        ],
                    ]);
            }
        }

        // Rata tengah kolom nomor
        $sheet->getStyle("A2:A{$lastRow}")
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Rata tengah tanggal dan status
        $sheet->getStyle("G2:H{$lastRow}")
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Rata tengah jumlah dan hasil panen
        $sheet->getStyle("I2:L{$lastRow}")
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Mengatur tinggi baris data
        for ($row = 2; $row <= $lastRow; $row++) {
            $sheet->getRowDimension($row)->setRowHeight(25);
        }

        return [];
    }
}
