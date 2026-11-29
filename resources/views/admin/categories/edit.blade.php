@extends('layouts.app')

@section('title', 'Edit Kategori - Admin Balikpapan')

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
</style>

<div class="container py-5">
    
    <!-- HEADER HALAMAN -->
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-dark-custom me-3 p-2" title="Kembali ke Daftar">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h3 class="fw-bold m-0 text-white">
            <i class="fas fa-edit me-2" style="color: #34d399;"></i>Edit Kategori: {{ $category->name }}
        </h3>
    </div>

    <!-- CARD FORM EDIT -->
    <div class="card card-admin-dark shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-body p-4 p-md-5">
            
            <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')
                
                <!-- INPUT NAMA KATEGORI -->
                <div class="mb-4">
                    <label for="name" class="form-label-dark">Nama Kategori / OPD <span class="text-danger">*</span></label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           class="form-control form-control-dark @error('name') is-invalid @enderror" 
                           placeholder="Contoh: Dinas Pendidikan, Festival Budaya, dll"
                           value="{{ old('name', $category->name) }}" 
                           required 
                           autofocus>
                    @error('name')
                        <div class="invalid-feedback-dark">{{ $message }}</div>
                    @enderror
                </div>

                <!-- INPUT DESKRIPSI -->
                <div class="mb-4">
                    <label for="description" class="form-label-dark">Deskripsi Singkat</label>
                    <textarea name="description" 
                              id="description" 
                              rows="3" 
                              class="form-control form-control-dark @error('description') is-invalid @enderror" 
                              placeholder="Jelaskan singkat tentang kategori ini...">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback-dark">{{ $message }}</div>
                    @enderror
                    <small class="text-muted mt-1 d-block">Opsional. Maksimal 255 karakter.</small>
                </div>

                <!-- TOMBOL AKSI -->
                <div class="d-flex justify-content-end gap-3 pt-3 border-top" style="border-color: rgba(255,255,255,0.08) !important;">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-dark-custom">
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