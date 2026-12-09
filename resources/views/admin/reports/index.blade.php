{{-- Halaman Laporan Rekapitulasi Admin dengan filter, DataTables, serta Export Excel --}}
@extends('layouts.admin')


@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[#1E241E]">Rekapitulasi Budidaya &amp; Export</h1>
                <p class="mt-1 text-sm text-stone-600">
                    Pantau progres seluruh tanaman siswa dan ekspor laporan dalam format Excel (.xlsx).
                </p>
            </div>

            {{-- Tombol Export Excel (.xlsx) dengan mempertahankan parameter filter aktif --}}
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.reports.excel', request()->query()) }}"
                    class="min-h-[40px] inline-flex items-center px-4 py-2 rounded-lg bg-[#1F451A] hover:bg-[#163313] text-white text-xs font-semibold">
                    Export Excel (.xlsx)
                </a>
            </div>
        </div>

        {{-- Filter Tanggal & Status --}}
        <form action="{{ route('admin.reports.index') }}" method="GET"
            class="p-4 rounded-xl border border-stone-200 bg-white flex flex-wrap items-end gap-3">
            <div>
                <label for="start_date" class="block text-xs font-semibold text-stone-700 mb-1">Dari Tanggal Tanam</label>
                <input type="date" id="start_date" name="start_date" value="{{ $startDate }}"
                    class="min-h-[40px] px-3 py-1.5 rounded-lg border border-stone-300 text-sm">
            </div>

            <div>
                <label for="end_date" class="block text-xs font-semibold text-stone-700 mb-1">Sampai Tanggal</label>
                <input type="date" id="end_date" name="end_date" value="{{ $endDate }}"
                    class="min-h-[40px] px-3 py-1.5 rounded-lg border border-stone-300 text-sm">
            </div>

            <div>
                <label for="status" class="block text-xs font-semibold text-stone-700 mb-1">Status Fase</label>
                <select id="status" name="status"
                    class="min-h-[40px] px-3 py-1.5 rounded-lg border border-stone-300 text-sm bg-white">
                    <option value="">Semua Status</option>
                    @foreach (['Semai', 'Vegetatif', 'Berbunga', 'Siap Panen', 'Selesai', 'Gagal'] as $st)
                        <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $st }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="min-h-[40px] px-4 py-2 rounded-lg bg-[#1F451A] text-white text-xs font-semibold">
                Terapkan Filter
            </button>

            @if ($startDate || $endDate || $status)
                <a href="{{ route('admin.reports.index') }}"
                    class="min-h-[40px] inline-flex items-center px-3 text-xs font-semibold text-stone-600 hover:text-[#1F451A]">
                    Reset
                </a>
            @endif
        </form>

        {{-- Tabel Rekapitulasi dengan DataTables --}}
        <div class="rounded-xl border border-stone-200 bg-white p-5 overflow-x-auto">
            <table id="reports-table" class="w-full text-left text-sm">
                <thead class="bg-[#FAFAF8] border-b border-stone-200 text-xs font-semibold text-stone-600">
                    <tr>
                        <th class="px-4 py-3">Siswa</th>
                        <th class="px-4 py-3">Tanaman / Pot</th>
                        <th class="px-4 py-3">Varietas</th>
                        <th class="px-4 py-3">Tgl Tanam</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Perawatan</th>
                        <th class="px-4 py-3">Hasil Panen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @foreach ($userPlants as $item)
                        @php $lastHarvest = $item->harvestLogs->last(); @endphp
                        <tr class="hover:bg-stone-50/70">
                            <td class="px-4 py-3 font-medium text-[#1E241E]">{{ $item->user->name ?? '-' }}</td>
                            <td class="px-4 py-3 font-semibold text-[#1F451A]">{{ $item->custom_name }}</td>
                            <td class="px-4 py-3 text-stone-600">{{ $item->plant->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-stone-600">{{ $item->planting_date->format('d M Y') }}</td>
                            <td class="px-4 py-3">
                                <span
                                    class="px-2 py-0.5 rounded bg-stone-100 text-stone-700 text-xs font-medium">{{ $item->status }}</span>
                            </td>
                            <td class="px-4 py-3 text-stone-700">{{ $item->careLogs->count() }}x</td>
                            <td class="px-4 py-3 text-xs text-stone-700">
                                @if ($lastHarvest)
                                    {{ $lastHarvest->yield_quantity }} {{ $lastHarvest->unit }}
                                    ({{ $lastHarvest->harvest_accuracy }})
                                @else
                                    Belum panen
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

{{-- Inisialisasi library DataTables untuk pencarian, pengurutan, dan pagination tabel laporan --}}
@push('scripts')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#reports-table').DataTable({
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    emptyTable: 'Belum ada data budidaya siswa.',
                    paginate: {
                        previous: 'Sebelumnya',
                        next: 'Berikutnya'
                    }
                }
            });
        });
    </script>
@endpush
