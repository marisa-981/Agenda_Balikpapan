@extends('layouts.app')

@section('title', 'Pengaturan Website - Admin Balikpapan')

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
    
    .invalid-feedback-dark {
        color: #f87171;
        font-size: 0.8rem;
        margin-top: 4px;
    }

    .alert-dark-success {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.3);
        color: #34d399;
        border-radius: 8px;
    }

    .section-divider {
        border-top: 1px solid rgba(255,255,255,0.08);
        margin: 24px 0;
        position: relative;
    }
    .section-title {
        position: absolute;
        top: -10px;
        left: 0;
        background: #1e293b;
        padding-right: 12px;
        color: #34d399;
        font-weight: 600;
        font-size: 0.9rem;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <!-- NOTIFIKASI SUKSES -->
            @if(session('success'))
                <div class="alert alert-dark-success alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- HEADER HALAMAN -->
            <div class="d-flex align-items-center mb-4">
                <h3 class="fw-bold m-0 text-white">
                    <i class="fas fa-cog me-2" style="color: #34d399;"></i>Pengaturan Website
                </h3>
            </div>

            <!-- CARD FORM PENGATURAN -->
            <div class="card card-admin-dark shadow-sm border-0 rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">
                    
                    <form method="POST" action="{{ route('admin.settings.update') }}">
                        @csrf
                        @method('PUT')

                        <!-- NAMA APLIKASI -->
                        <div class="mb-4">
                            <label for="app_name" class="form-label-dark">Nama Aplikasi <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="app_name" 
                                   id="app_name" 
                                   class="form-control form-control-dark @error('app_name') is-invalid @enderror" 
                                   placeholder="Contoh: Agenda Balikpapan"
                                   value="{{ old('app_name', $settings['app_name'] ?? '') }}" 
                                   required>
                            <small class="text-muted mt-1 d-block">Akan muncul di navbar dan title browser.</small>
                            @error('app_name')<div class="invalid-feedback-dark">{{ $message }}</div>@enderror
                        </div>

                        <!-- DESKRIPSI APLIKASI -->
                        <div class="mb-4">
                            <label for="app_description" class="form-label-dark">Deskripsi Aplikasi</label>
                            <textarea name="app_description" 
                                      id="app_description" 
                                      rows="3" 
                                      class="form-control form-control-dark @error('app_description') is-invalid @enderror" 
                                      placeholder="Deskripsi singkat untuk SEO dan meta tag...">{{ old('app_description', $settings['app_description'] ?? '') }}</textarea>
                            @error('app_description')<div class="invalid-feedback-dark">{{ $message }}</div>@enderror
                        </div>

                        <!-- TEKS FOOTER -->
                        <div class="mb-4">
                            <label for="footer_text" class="form-label-dark">Teks Footer</label>
                            <input type="text" 
                                   name="footer_text" 
                                   id="footer_text" 
                                   class="form-control form-control-dark @error('footer_text') is-invalid @enderror" 
                                   placeholder="© 2024 Pemerintah Kota Balikpapan"
                                   value="{{ old('footer_text', $settings['footer_text'] ?? '') }}">
                            <small class="text-muted mt-1 d-block">Teks copyright di bagian bawah website.</small>
                            @error('footer_text')<div class="invalid-feedback-dark">{{ $message }}</div>@enderror
                        </div>

                        <!-- DIVIDER INFORMASI KONTAK -->
                        <div class="section-divider">
                            <span class="section-title"><i class="fas fa-address-card me-1"></i>Informasi Kontak</span>
                        </div>

                        <!-- EMAIL KONTAK -->
                        <div class="mb-4">
                            <label for="contact_email" class="form-label-dark">Email Kontak</label>
                            <input type="email" 
                                   name="contact_email" 
                                   id="contact_email" 
                                   class="form-control form-control-dark @error('contact_email') is-invalid @enderror" 
                                   placeholder="admin@balikpapan.go.id"
                                   value="{{ old('contact_email', $settings['contact_email'] ?? '') }}">
                            @error('contact_email')<div class="invalid-feedback-dark">{{ $message }}</div>@enderror
                        </div>

                        <!-- TELEPON KONTAK -->
                        <div class="mb-4">
                            <label for="contact_phone" class="form-label-dark">Nomor Telepon</label>
                            <input type="text" 
                                   name="contact_phone" 
                                   id="contact_phone" 
                                   class="form-control form-control-dark @error('contact_phone') is-invalid @enderror" 
                                   placeholder="0812-xxxx-xxxx"
                                   value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}">
                            @error('contact_phone')<div class="invalid-feedback-dark">{{ $message }}</div>@enderror
                        </div>

                        <!-- TOMBOL SIMPAN -->
                        <div class="d-grid pt-3 border-top" style="border-color: rgba(255,255,255,0.08) !important;">
                            <button type="submit" class="btn btn-emerald btn-lg rounded-pill fw-bold">
                                <i class="fas fa-save me-2"></i>Simpan Pengaturan
                            </button>
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection