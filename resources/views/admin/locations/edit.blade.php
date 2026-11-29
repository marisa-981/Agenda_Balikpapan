@extends('layouts.app')

@section('title', 'Edit Lokasi - Admin Balikpapan')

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
    
    .form-label-dark {
        color: #94a3b8;
        font-weight: 600;
        font-size: 0.85rem;
        margin-bottom: 8px;
    }
    
    .form-control-dark {
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid rgba(255,255,255,0.1);
        color: white;
        border-radius: 8px;
        padding: 10px 16px;
        transition: all 0.2s;
    }
    .form-control-dark:focus {
        background: rgba(15, 23, 42, 0.8);
        border-color: #059669;
        color: white;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15);
    }
    .form-control-dark::placeholder { color: #64748b; }
    
    .btn-emerald {
        background: #059669;
        border: none;
        color: white;
        border-radius: 8px;
        font-weight: 600;
        padding: 10px 24px;
        transition: all 0.2s;
    }
    .btn-emerald:hover { background: #047857; color: white; }
    
    .btn-outline-dark-custom {
        background: transparent;
        border: 1px solid rgba(255,255,255,0.1);
        color: #94a3b8;
        border-radius: 8px;
        font-weight: 600;
        padding: 10px 24px;
        transition: all 0.2s;
    }
    .btn-outline-dark-custom:hover { 
        background: rgba(255,255,255,0.05); 
        color: white; 
        border-color: rgba(255,255,255,0.2); 
    }
    
    .invalid-feedback-dark {
        color: #f87171;
        font-size: 0.8rem;
        margin-top: 4px;
    }

    .coord-hint {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 4px;
    }

    .input-group-text-dark {
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid rgba(255,255,255,0.1);
        border-right: none;
        color: #34d399;
        border-radius: 8px 0 0 8px;
    }
</style>

<div class="container py-5">
    
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.locations.index') }}" class="btn btn-outline-dark-custom me-3 p-2" title="Kembali">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h3 class="fw-bold m-0 text-white">
            <i class="fas fa-edit me-2" style="color: #34d399;"></i>Edit Lokasi: {{ $location->name }}
        </h3>
    </div>

    <div class="card card-admin-dark shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-body p-4 p-md-5">
            
            <form action="{{ route('admin.locations.update', $location) }}" method="POST">
                @csrf
                @method('PUT')
                
                <!-- NAMA LOKASI -->
                <div class="mb-4">
                    <label for="name" class="form-label-dark">Nama Lokasi <span class="text-danger">*</span></label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           class="form-control form-control-dark @error('name') is-invalid @enderror" 
                           value="{{ old('name', $location->name) }}" 
                           required 
                           autofocus>
                    @error('name')<div class="invalid-feedback-dark">{{ $message }}</div>@enderror
                </div>

                <!-- ALAMAT LENGKAP -->
                <div class="mb-4">
                    <label for="address" class="form-label-dark">Alamat Lengkap</label>
                    <textarea name="address" 
                              id="address" 
                              rows="3" 
                              class="form-control form-control-dark @error('address') is-invalid @enderror" 
                              placeholder="Jalan, RT/RW...">{{ old('address', $location->address) }}</textarea>
                    @error('address')<div class="invalid-feedback-dark">{{ $message }}</div>@enderror
                </div>

                <!-- LINK GOOGLE MAPS (AUTO-FILL DATA LAMA) -->
                <div class="mb-4">
                    <label for="google_maps_link" class="form-label-dark">
                        <i class="fab fa-google me-1"></i> Link Google Maps
                    </label>
                    <div class="input-group">
                        <span class="input-group-text input-group-text-dark"><i class="fas fa-link"></i></span>
                        <input type="url" 
                               name="google_maps_link" 
                               id="google_maps_link" 
                               class="form-control form-control-dark @error('google_maps_link') is-invalid @enderror" 
                               style="border-radius: 0 8px 8px 0;"
                               placeholder="Paste link share dari aplikasi Google Maps..."
                               value="{{ old('google_maps_link', $location->google_maps_link ?? '') }}">
                    </div>
                    <div class="coord-hint mt-2">
                        <i class="fas fa-magic me-1" style="color: #34d399;"></i> 
                        Opsional: Paste link baru jika ingin mengubah koordinat secara otomatis.
                    </div>
                    @error('google_maps_link')<div class="invalid-feedback-dark">{{ $message }}</div>@enderror
                </div>

                <!-- ✅ KOORDINAT MANUAL (DIKEMBALIKAN AGAR PASTI TERSIMPAN) -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label for="latitude" class="form-label-dark">Garis Lintang (Latitude)</label>
                        <input type="number" step="any" name="latitude" id="latitude" 
                               class="form-control form-control-dark @error('latitude') is-invalid @enderror" 
                               placeholder="-1.2675" 
                               value="{{ old('latitude', $location->latitude) }}">
                        <div class="coord-hint"><i class="fas fa-info-circle me-1"></i>Contoh: -1.2675</div>
                        @error('latitude')<div class="invalid-feedback-dark">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label for="longitude" class="form-label-dark">Garis Bujur (Longitude)</label>
                        <input type="number" step="any" name="longitude" id="longitude" 
                               class="form-control form-control-dark @error('longitude') is-invalid @enderror" 
                               placeholder="116.8289" 
                               value="{{ old('longitude', $location->longitude) }}">
                        <div class="coord-hint"><i class="fas fa-info-circle me-1"></i>Contoh: 116.8289</div>
                        @error('longitude')<div class="invalid-feedback-dark">{{ $message }}</div>@enderror
                    </div>
                </div>

                <!-- TOMBOL AKSI -->
                <div class="d-flex justify-content-end gap-3 pt-3 border-top" style="border-color: rgba(255,255,255,0.08) !important;">
                    <a href="{{ route('admin.locations.index') }}" class="btn btn-outline-dark-custom">Batal</a>
                    <button type="submit" class="btn btn-emerald">
                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                    </button>
                </div>
                
            </form>
        </div>
    </div>
</div>

@endsection