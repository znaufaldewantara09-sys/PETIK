{{-- Template PDF (DomPDF) laporan jurnal budidaya pribadi siswa --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Jurnal Budidaya: {{ $userPlant->custom_name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1E241E; }
        h1 { font-size: 16px; color: #1F451A; margin-bottom: 4px; }
        h2 { font-size: 13px; color: #1F451A; margin-top: 16px; margin-bottom: 6px; border-bottom: 1px solid #D6D3D1; padding-bottom: 3px; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { border: 1px solid #D6D3D1; padding: 6px; text-align: left; }
        th { background-color: #F2F5EE; color: #1F451A; font-weight: bold; }
        .meta { margin-bottom: 12px; font-size: 11px; }
    </style>
</head>
<body>
    <h1>Jurnal Budidaya Tanaman PETIK</h1>
    <div class="meta">
        <strong>Siswa:</strong> {{ $userPlant->user->name }} |
        <strong>Tanaman:</strong> {{ $userPlant->custom_name }} ({{ $userPlant->plant->name }}) |
        <strong>Media:</strong> {{ $userPlant->planting_medium }}<br>
        <strong>Tanggal Tanam:</strong> {{ $userPlant->planting_date->format('d M Y') }} |
        <strong>Estimasi Panen:</strong> {{ $userPlant->estimated_harvest->format('d M Y') }} |
        <strong>Status:</strong> {{ $userPlant->status }}
    </div>

    <h2>1. Riwayat Perawatan ({{ $userPlant->careLogs->count() }})</h2>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Tindakan</th>
                <th>Takaran</th>
                <th>Bahan Dipakai</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            {{-- @forelse = gabungan @foreach + @empty; jika data kosong otomatis menampilkan baris @empty --}}
            @forelse ($userPlant->careLogs as $log)
                <tr>
                    <td>{{ $log->action_date->format('d M Y') }}</td>
                    <td>{{ $log->action_type }}</td>
                    <td>{{ $log->amount_or_dose ?: '-' }}</td>
                    <td>
                        @if ($log->supplyUsages->isNotEmpty())
                            @foreach ($log->supplyUsages as $u)
                                {{ $u->supply->name }} ({{ $u->qty_used }} {{ $u->supply->unit }})<br>
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $log->notes ?: '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada catatan perawatan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>2. Jurnal Pertumbuhan Fisik ({{ $userPlant->growthLogs->count() }})</h2>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Fase</th>
                <th>Tinggi (cm)</th>
                <th>Jumlah Daun</th>
                <th>Kondisi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($userPlant->growthLogs as $g)
                <tr>
                    <td>{{ $g->log_date->format('d M Y') }}</td>
                    <td>{{ $g->growth_stage }}</td>
                    <td>{{ $g->height_cm ?? '-' }}</td>
                    <td>{{ $g->leaf_count ?? '-' }}</td>
                    <td>{{ $g->health_condition }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada catatan pertumbuhan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>3. Realisasi Panen</h2>
    <table>
        <thead>
            <tr>
                <th>Tanggal Panen</th>
                <th>Hasil</th>
                <th>Grade</th>
                <th>Umur (Hari)</th>
                <th>Evaluasi Akurasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($userPlant->harvestLogs as $h)
                <tr>
                    <td>{{ $h->harvest_date->format('d M Y') }}</td>
                    <td>{{ $h->yield_quantity }} {{ $h->unit }}</td>
                    <td>{{ $h->quality_rating }}</td>
                    <td>{{ $h->days_from_planting }} hari</td>
                    <td>{{ $h->harvest_accuracy }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada catatan panen.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
