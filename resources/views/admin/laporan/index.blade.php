@extends('layouts.admin')
@section('judul', 'Laporan')

@section('konten')
<h1 class="h3 fw-bold">Laporan Ide</h1>
<div class="card">
    <div class="card-body table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Ide</th><th>Pelapor</th><th>Alasan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($reports as $report)
                    <tr>
                        <td class="fw-semibold">{{ $report->idea->judul }}</td>
                        <td>{{ $report->user->nama }}</td>
                        <td>{{ Str::limit($report->alasan, 60) }}</td>
                        <td>@include('partials.status-laporan')</td>
                        <td class="text-end"><a href="{{ route('admin.laporan.show', $report->id_laporan) }}" class="btn btn-sm btn-outline-primary">Tinjau</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada laporan.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">{{ $reports->links() }}</div>
    </div>
</div>
@endsection
