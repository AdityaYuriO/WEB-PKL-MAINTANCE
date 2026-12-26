@extends('layout.main')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div style="max-width:1180px;margin:0 auto;">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">Monitoring &amp; Regenerasi Recap {{ $year }} AI</h1>
                <p class="text-muted small mb-0">
                    AI hanya berjalan satu kali per siswa saat pertama kali membuka Recap. Regenerasi otomatis dinonaktifkan; hanya Administrator yang dapat memicu regenerasi ulang per siswa.
                </p>
            </div>
            <span class="badge bg-label-secondary" style="font-size:0.78rem;">
                Provider Aktif: <strong>{{ strtoupper($provider) }}</strong>
            </span>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card border h-100">
                    <div class="card-body py-3">
                        <div class="text-muted small">Selesai (AI / Total)</div>
                        <div class="h4 fw-bold mb-0 mt-1">{{ (int) ($summary->ai_cnt ?? 0) }} / {{ (int) ($summary->completed_cnt ?? 0) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border h-100">
                    <div class="card-body py-3">
                        <div class="text-muted small">Pending / Processing</div>
                        <div class="h4 fw-bold mb-0 mt-1">{{ (int) ($summary->pending_cnt ?? 0) }} / {{ (int) ($summary->processing_cnt ?? 0) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border h-100">
                    <div class="card-body py-3">
                        <div class="text-muted small">Fallback / Failed</div>
                        <div class="h4 fw-bold mb-0 mt-1 text-warning">{{ (int) ($summary->fallback_cnt ?? 0) }} / {{ (int) ($summary->failed_cnt ?? 0) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border h-100">
                    <div class="card-body py-3">
                        <div class="text-muted small">Total Token Tercatat</div>
                        <div class="h4 fw-bold mb-0 mt-1">{{ number_format((int) ($summary->sum_total_tokens ?? 0), 0, ',', '.') }}</div>
                        <div class="text-muted" style="font-size:0.72rem;">
                            Prompt {{ number_format((int) ($summary->sum_prompt_tokens ?? 0), 0, ',', '.') }} &middot; Output {{ number_format((int) ($summary->sum_completion_tokens ?? 0), 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border">
            <div class="card-body border-bottom py-3">
                <form method="GET" action="{{ route('administrator.recap-ai.index') }}" class="row g-2 align-items-center">
                    <div class="col-12 col-md-5">
                        <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari nama atau NIS siswa...">
                    </div>
                    <div class="col-8 col-md-3">
                        <select name="status" class="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            <option value="completed" {{ $statusFilter === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="pending" {{ $statusFilter === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $statusFilter === 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="failed" {{ $statusFilter === 'failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                    </div>
                    <div class="col-4 col-md-auto">
                        <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                    </div>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle" style="font-size:0.84rem;">
                    <thead class="table-light">
                        <tr>
                            <th>Siswa</th>
                            <th>Status</th>
                            <th>Sumber</th>
                            <th>Predikat</th>
                            <th>Token (In/Out/Total)</th>
                            <th>Kode Error</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($results as $row)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $row->user?->name ?? ('User #'.$row->user_id) }}</div>
                                    <div class="text-muted" style="font-size:0.75rem;">{{ $row->user?->nip ?: '-' }}</div>
                                </td>
                                <td>
                                    @if ($row->status === 'completed')
                                        <span class="badge bg-label-success">Completed</span>
                                    @elseif ($row->status === 'failed')
                                        <span class="badge bg-label-danger">Failed</span>
                                    @elseif ($row->status === 'processing')
                                        <span class="badge bg-label-info">Processing</span>
                                    @else
                                        <span class="badge bg-label-warning">Pending</span>
                                    @endif
                                </td>
                                <td>{{ strtoupper($row->source) }}</td>
                                <td>{{ $row->predicate ?: '-' }}</td>
                                <td style="font-variant-numeric:tabular-nums;">
                                    {{ $row->prompt_tokens }} / {{ $row->completion_tokens }} / <strong>{{ $row->total_tokens }}</strong>
                                </td>
                                <td class="text-muted">{{ $row->error_code ?: '-' }}</td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('administrator.recap-ai.regenerate', ['userId' => $row->user_id]) }}" onsubmit="return confirm('Regenerasi predikat AI untuk siswa ini?');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Regenerasi</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada siswa yang membuka Recap {{ $year }}.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($results->hasPages())
                <div class="card-footer py-2">
                    {{ $results->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
