@extends('layouts.app')

@section('title', 'Daftar Agenda - Admin Balikpapan')

@section('content')

<!-- STYLE KHUSUS DARK MODE ADMIN (TERISOLASI) -->
<style>
    body { background-color: #0f172a !important; color: #e2e8f0 !important; }
    
    .card-admin-dark {
        background: #1e293b;
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.2);
        color: #e2e8f0;
    }
    
    .table-admin-dark {
        color: #e2e8f0;
        --bs-table-bg: transparent;
        --bs-table-border-color: rgba(255,255,255,0.08);
    }
    .table-admin-dark th {
        color: #94a3b8;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        background: transparent !important;
    }
    .table-admin-dark td {
        vertical-align: middle;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        color: #e2e8f0;
    }
    
    .btn-emerald {
        background: #059669;
        border: none;
        color: white;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.2s;
    }
    .btn-emerald:hover { background: #047857; color: white; }
    
    .btn-action-icon {
        width: 32px; height: 32px;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 8px;
        border: 1px solid rgba(255,255,255,0.1);
        color: #94a3b8;
        transition: all 0.2s;
        margin-right: 4px;
        background: transparent;
    }
    .btn-action-icon:hover { background: rgba(255,255,255,0.05); color: white; border-color: rgba(255,255,255,0.2); }
    .btn-action-icon.edit:hover { color: #34d399; border-color: #34d399; }
    .btn-action-icon.delete:hover { color: #f87171; border-color: #f87171; }
    .btn-action-icon.pdf:hover { color: #60a5fa; border-color: #60a5fa; }

    /* Alert Dark Mode */
    .alert-dark-success {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.3);
        color: #34d399;
        border-radius: 8px;
    }
    .alert-dark-danger {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.3);
        color: #f87171;
        border-radius: 8px;
    }
</style>

<div class="container py-5">
    
    <!-- NOTIFIKASI DARK MODE -->
    @if(session('success'))
        <div class="alert alert-dark-success alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-dark-danger alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- HEADER & TOMBOL TAMBAH -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h3 class="fw-bold m-0 text-white">
            <i class="fas fa-list-ul me-2" style="color: #34d399;"></i>Daftar Semua Agenda
        </h3>
        <a href="{{ route('admin.events.create') }}" class="btn btn-emerald rounded-pill px-4 shadow-sm">
            <i class="fas fa-plus me-2"></i>Tambah Agenda Baru
        </a>
    </div>

    <!-- CARD TABEL DARK -->
    <div class="card card-admin-dark shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-admin-dark table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center">#</th>
                            <th width="30%">Judul Kegiatan</th>
                            <th width="15%">Tanggal & Waktu</th>
                            <th width="15%">Kategori</th>
                            <th width="15%">Lokasi</th>
                            <th width="20%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $key => $event)
                        <tr>
                            <td class="text-center text-muted">{{ $events->firstItem() + $key }}</td>
                            
                            <!-- Judul -->
                            <td>
                                <span class="fw-bold text-white d-block">{{ Str::limit($event->title, 45) }}</span>
                                <small class="text-muted">{{ Str::limit($event->description ?? '', 35) }}</small>
                            </td>
                            
                            <!-- Tanggal & Waktu -->
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    <span class="badge rounded-2 w-fit" style="background: rgba(16, 185, 129, 0.1); color: #34d399; font-size: 0.75rem;">
                                        <i class="far fa-calendar-alt me-1"></i> {{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d M Y') }}
                                    </span>
                                    <span class="badge rounded-2 w-fit" style="background: rgba(255, 255, 255, 0.05); color: #94a3b8; font-size: 0.75rem;">
                                        <i class="far fa-clock me-1"></i> {{ $event->start_time }}
                                    </span>
                                </div>
                            </td>
                            
                            <!-- Kategori -->
                            <td>
                                <span class="badge rounded-pill px-3 py-1" style="background: rgba(52, 211, 153, 0.1); color: #34d399; border: 1px solid rgba(52, 211, 153, 0.2);">
                                    {{ $event->category->name ?? '-' }}
                                </span>
                            </td>
                            
                            <!-- Lokasi (Warna Terang) -->
                            <td class="small text-light" style="color: #e2e8f0 !important;">
                                <i class="fas fa-map-marker-alt me-1" style="color: #34d399;"></i>
                                {{ Str::limit($event->location->name ?? '-', 20) }}
                            </td>
                            
                            <!-- Tombol Aksi Minimalis -->
                            <td class="text-center">
                                <a href="{{ route('admin.events.edit', $event) }}" 
                                   class="btn-action-icon edit" title="Edit Agenda">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                <a href="{{ route('admin.events.export-pdf', $event) }}" 
                                   class="btn-action-icon pdf" 
                                   title="Export ke PDF" 
                                   target="_blank">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                                
                                <form action="{{ route('admin.events.destroy', $event) }}" method="POST" class="d-inline" 
                                      onsubmit="return confirm('Yakin ingin menghapus agenda ini?')">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="btn-action-icon delete" title="Hapus Agenda">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-folder-open fa-3x mb-3 d-block opacity-25" style="color: #94a3b8;"></i>
                                <p class="text-muted mb-0">Belum ada data agenda. Silakan tambah agenda baru.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Pagination -->
        @if($events->hasPages())
        <div class="card-footer bg-transparent border-top-0 py-3" style="border-top: 1px solid rgba(255,255,255,0.08) !important;">
            {{ $events->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>

@endsection