@extends('layouts.app')

@section('title', 'Daftar Lokasi - Admin Balikpapan')

@section('content')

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

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h3 class="fw-bold m-0 text-white">
            <i class="fas fa-map-marker-alt me-2" style="color: #34d399;"></i>Daftar Lokasi Acara
        </h3>
        <a href="{{ route('admin.locations.create') }}" class="btn btn-emerald rounded-pill px-4 shadow-sm">
            <i class="fas fa-plus me-2"></i>Tambah Lokasi Baru
        </a>
    </div>

    <div class="card card-admin-dark shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-admin-dark table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center">#</th>
                            <th width="35%">Nama Lokasi</th>
                            <th width="30%">Alamat Lengkap</th>
                            <th width="15%" class="text-center">Koordinat</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($locations as $key => $location)
                        <tr>
                            {{-- ✅ FIXED: PENOMORAN AMAN UNTUK PAGINATE ATAU ALL() --}}
                            <td class="text-center text-muted">
                                @if(method_exists($locations, 'firstItem'))
                                    {{ $locations->firstItem() + $key }}
                                @else
                                    {{ $key + 1 }}
                                @endif
                            </td>
                            
                            <td>
                                <span class="fw-bold text-white d-block">{{ $location->name }}</span>
                            </td>
                            
                            <td class="small text-muted">
                                {{ Str::limit($location->address ?? '-', 60) }}
                            </td>
                            
                            <td class="text-center">
                                @if($location->latitude && $location->longitude)
                                    <span class="badge rounded-pill px-3 py-1" style="background: rgba(52, 211, 153, 0.1); color: #34d399; border: 1px solid rgba(52, 211, 153, 0.2);">
                                        <i class="fas fa-check-circle me-1"></i>Valid
                                    </span>
                                @else
                                    <span class="badge rounded-pill px-3 py-1" style="background: rgba(239, 68, 68, 0.1); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.2);">
                                        <i class="fas fa-times-circle me-1"></i>Kosong
                                    </span>
                                @endif
                            </td>
                            
                            <td class="text-center">
                                <a href="{{ route('admin.locations.edit', $location) }}" 
                                   class="btn-action-icon edit" title="Edit Lokasi">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                <form action="{{ route('admin.locations.destroy', $location) }}" method="POST" class="d-inline" 
                                      onsubmit="return confirm('Yakin ingin menghapus lokasi ini? Agenda yang menggunakan lokasi ini mungkin akan kehilangan referensi.')">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="btn-action-icon delete" title="Hapus Lokasi">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="fas fa-map-marked-alt fa-3x mb-3 d-block opacity-25" style="color: #94a3b8;"></i>
                                <p class="text-muted mb-0">Belum ada data lokasi. Silakan tambah lokasi baru.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if(method_exists($locations, 'hasPages') && $locations->hasPages())
        <div class="card-footer bg-transparent border-top-0 py-3" style="border-top: 1px solid rgba(255,255,255,0.08) !important;">
            {{ $locations->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>

@endsection