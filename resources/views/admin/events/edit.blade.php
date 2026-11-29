@extends('layouts.app')

@section('title', 'Edit Agenda - Admin Balikpapan')

@section('content')

<!-- STYLE KHUSUS FORM DARK MODE -->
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
    
    .form-control-dark, .form-select-dark {
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid rgba(255,255,255,0.1);
        color: white;
        border-radius: 8px;
        padding: 10px 16px;
        transition: all 0.2s;
    }
    .form-control-dark:focus, .form-select-dark:focus {
        background: rgba(15, 23, 42, 0.8);
        border-color: #059669;
        color: white;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15);
    }
    .form-control-dark::placeholder { color: #64748b; }
    .form-select-dark option { background-color: #1e293b; color: white; }
    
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
</style>

<div class="container py-5">
    
    <!-- HEADER HALAMAN -->
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.events.index') }}" class="btn btn-outline-dark-custom me-3 p-2" title="Kembali ke Daftar">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h3 class="fw-bold m-0 text-white">
            <i class="fas fa-edit me-2" style="color: #34d399;"></i>Edit Agenda: {{ Str::limit($event->title, 40) }}
        </h3>
    </div>

    <!-- CARD FORM EDIT -->
    <div class="card card-admin-dark shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-body p-4 p-md-5">
            
            <form action="{{ route('admin.events.update', $event) }}" method="POST">
                @csrf
                @method('PUT')
                
                <!-- JUDUL KEGIATAN -->
                <div class="mb-4">
                    <label for="title" class="form-label-dark">Judul Kegiatan <span class="text-danger">*</span></label>
                    <input type="text" 
                           name="title" 
                           id="title" 
                           class="form-control form-control-dark @error('title') is-invalid @enderror" 
                           placeholder="Masukkan judul kegiatan..."
                           value="{{ old('title', $event->title) }}" 
                           required 
                           autofocus>
                    @error('title')
                        <div class="invalid-feedback-dark">{{ $message }}</div>
                    @enderror
                </div>

                <!-- DESKRIPSI -->
                <div class="mb-4">
                    <label for="description" class="form-label-dark">Deskripsi Kegiatan</label>
                    <textarea name="description" 
                              id="description" 
                              rows="3" 
                              class="form-control form-control-dark @error('description') is-invalid @enderror" 
                              placeholder="Jelaskan detail kegiatan...">{{ old('description', $event->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback-dark">{{ $message }}</div>
                    @enderror
                </div>

                <!-- GRID 2 KOLOM: TANGGAL & WAKTU -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label for="event_date" class="form-label-dark">Tanggal Acara <span class="text-danger">*</span></label>
                        <input type="date" 
                               name="event_date" 
                               id="event_date" 
                               class="form-control form-control-dark @error('event_date') is-invalid @enderror" 
                               value="{{ old('event_date', \Carbon\Carbon::parse($event->event_date)->format('Y-m-d')) }}" 
                               required>
                        @error('event_date')
                            <div class="invalid-feedback-dark">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label for="start_time" class="form-label-dark">Waktu Mulai <span class="text-danger">*</span></label>
                        <input type="time" 
                               name="start_time" 
                               id="start_time" 
                               class="form-control form-control-dark @error('start_time') is-invalid @enderror" 
                               value="{{ old('start_time', $event->start_time) }}" 
                               required>
                        @error('start_time')
                            <div class="invalid-feedback-dark">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- GRID 2 KOLOM: KATEGORI & LOKASI -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label for="category_id" class="form-label-dark">Kategori / OPD <span class="text-danger">*</span></label>
                        <select name="category_id" 
                                id="category_id" 
                                class="form-select form-select-dark @error('category_id') is-invalid @enderror" 
                                required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" 
                                    {{ old('category_id', $event->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback-dark">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label for="location_id" class="form-label-dark">Lokasi Acara <span class="text-danger">*</span></label>
                        <select name="location_id" 
                                id="location_id" 
                                class="form-select form-select-dark @error('location_id') is-invalid @enderror" 
                                required>
                            <option value="">Pilih Lokasi</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" 
                                    {{ old('location_id', $event->location_id) == $loc->id ? 'selected' : '' }}>
                                    {{ $loc->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('location_id')
                            <div class="invalid-feedback-dark">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- PESERTA (OPSIONAL) -->
                <div class="mb-4">
                    <label for="participants" class="form-label-dark">Target Peserta</label>
                    <input type="text" 
                           name="participants" 
                           id="participants" 
                           class="form-control form-control-dark @error('participants') is-invalid @enderror" 
                           placeholder="Contoh: Umum, Pegawai Pemkot, dll"
                           value="{{ old('participants', $event->participants) }}">
                    @error('participants')
                        <div class="invalid-feedback-dark">{{ $message }}</div>
                    @enderror
                </div>

                <!-- ✅ KOORDINAT MANUAL (DIKEMBALIKAN) -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label for="latitude" class="form-label-dark">Latitude</label>
                        <input type="number" 
                               step="any" 
                               name="latitude" 
                               id="latitude" 
                               class="form-control form-control-dark @error('latitude') is-invalid @enderror" 
                               placeholder="-1.2675"
                               value="{{ old('latitude', $event->latitude) }}">
                        <div class="coord-hint"><i class="fas fa-info-circle me-1"></i>Garis lintang (contoh: -1.2675)</div>
                        @error('latitude')
                            <div class="invalid-feedback-dark">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label for="longitude" class="form-label-dark">Longitude</label>
                        <input type="number" 
                               step="any" 
                               name="longitude" 
                               id="longitude" 
                               class="form-control form-control-dark @error('longitude') is-invalid @enderror" 
                               placeholder="116.8289"
                               value="{{ old('longitude', $event->longitude) }}">
                        <div class="coord-hint"><i class="fas fa-info-circle me-1"></i>Garis bujur (contoh: 116.8289)</div>
                        @error('longitude')
                            <div class="invalid-feedback-dark">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- TOMBOL AKSI -->
                <div class="d-flex justify-content-end gap-3 pt-3 border-top" style="border-color: rgba(255,255,255,0.08) !important;">
                    <a href="{{ route('admin.events.index') }}" class="btn btn-outline-dark-custom">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-emerald">
                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                    </button>
                </div>
                
            </form>
        </div>
    </div>
</div>

@endsection