@extends('layouts.app')
@section('title', 'Log Aktivitas')

@section('content')
<div class="page-header">
    <div class="page-title">🕐 Log Aktivitas User</div>
    <span style="font-size:12px;color:var(--text-muted);">Riwayat semua aksi pengguna di sistem</span>
</div>

<div class="card">
    <div class="table-controls">
        <div class="entries-info">Total <strong>{{ $logs->total() }}</strong> log</div>
        <form method="GET" action="{{ route('aktivitas.index') }}" class="table-search">
            <label>Cari:</label>
            <input type="text" name="search" value="{{ $search }}" placeholder="Deskripsi / nama aksi...">
            <button class="btn btn-secondary btn-sm" type="submit"><i class="bi bi-search"></i></button>
            @if($search)<a href="{{ route('aktivitas.index') }}" class="btn btn-secondary btn-sm">✕</a>@endif
        </form>
    </div>

    <div style="overflow-x:auto;">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Pengguna</th>
                <th>Role</th>
                <th>Aksi</th>
                <th>Deskripsi</th>
                <th>IP Address</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $i => $log)
            <tr>
                <td style="color:var(--text-muted);">{{ $logs->firstItem() + $i }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <div style="width:28px;height:28px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:700;flex-shrink:0;">
                            {{ strtoupper(substr($log->user?->name ?? '?', 0, 1)) }}
                        </div>
                        <span style="font-weight:600;font-size:13px;">{{ $log->user?->name ?? 'System' }}</span>
                    </div>
                </td>
                <td>
                    <span class="badge {{ $log->user?->role?->role === 'pemiliktoko' ? 'badge-primary' : 'badge-secondary' }}" style="font-size:10px;">
                        {{ $log->user?->role?->role ?? '-' }}
                    </span>
                </td>
                <td>
                    <span class="badge badge-secondary" style="font-size:11px;">{{ $log->log_name }}</span>
                </td>
                <td style="max-width:280px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    {{ $log->description }}
                </td>
                <td style="font-family:monospace;font-size:12px;color:var(--text-muted);">
                    {{ $log->ip_address ?? '-' }}
                </td>
                <td style="color:var(--text-muted);font-size:12px;white-space:nowrap;">
                    {{ $log->created_at->format('d M Y H:i') }}
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center" style="padding:32px;color:var(--text-muted);">Belum ada log aktivitas.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>

    @if($logs->hasPages())
    <div class="table-footer">
        <span>Halaman {{ $logs->currentPage() }} dari {{ $logs->lastPage() }}</span>
        <div class="pagination">
            @if(!$logs->onFirstPage())<a href="{{ $logs->previousPageUrl() }}" class="page-btn">‹</a>@else<span class="page-btn disabled">‹</span>@endif
            @foreach($logs->getUrlRange(1, $logs->lastPage()) as $page => $url)
                <a href="{{ $url }}" class="page-btn {{ $page == $logs->currentPage() ? 'active' : '' }}">{{ $page }}</a>
            @endforeach
            @if($logs->hasMorePages())<a href="{{ $logs->nextPageUrl() }}" class="page-btn">›</a>@else<span class="page-btn disabled">›</span>@endif
        </div>
    </div>
    @endif
</div>
@endsection
