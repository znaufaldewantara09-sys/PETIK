{{-- Template PDF (DomPDF) rekapitulasi budidaya seluruh siswa untuk Admin / Guru --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekapitulasi Budidaya Siswa PETIK</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1E241E; }
        h1 { font-size: 15px; color: #1F451A; margin-bottom: 4px; }
        p { margin: 0 0 10px 0; color: #57534E; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #D6D3D1; padding: 6px; text-align: left; }
        th { background-color: #F2F5EE; color: #1F451A; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Rekapitulasi Monitoring Budidaya Tanaman Siswa (PETIK)</h1>
    <p>
        Dicetak pada {{ now()->format('d M Y H:i') }}
        @if ($startDate || $endDate)
            | Periode Tanam: {{ $startDate ?: '-' }} s/d {{ $endDate ?: '-' }}
        @endif
        @if ($status)
            | Status: {{ $status }}
        @endif
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Nama Pot</th>
                <th>Varietas (Kategori)</th>
                <th>Media</th>
                <th>Tgl Tanam</th>
                <th>Status</th>
                <th>Perawatan</th>
                <th>Hasil Panen</th>
                <th>Akurasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($userPlants as $idx => $item)
                @php $lastHarvest = $item->harvestLogs->last(); @endphp
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $item->user->name ?? '-' }}</td>
                    <td>{{ $item->custom_name }}</td>
                    <td>{{ $item->plant->name ?? '-' }} ({{ $item->plant->category->name ?? '-' }})</td>
                    <td>{{ $item->planting_medium }}</td>
                    <td>{{ $item->planting_date->format('d M Y') }}</td>
                    <td>{{ $item->status }}</td>
                    <td>{{ $item->careLogs->count() }}x</td>
                    <td>{{ $lastHarvest ? "{$lastHarvest->yield_quantity} {$lastHarvest->unit} ({$lastHarvest->quality_rating})" : 'Belum panen' }}</td>
                    <td>{{ $lastHarvest ? $lastHarvest->harvest_accuracy : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10">Tidak ada data budidaya yang sesuai dengan filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
