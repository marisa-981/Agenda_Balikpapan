@extends('layouts.app')

@section('title', $event->title . ' - Agenda Balikpapan')

@section('content')

<!-- STYLE KHUSUS DETAIL AGENDA DARK TECH -->
<style>
    /* Pastikan body tetap gelap senada */
    body { background-color: #0f172a !important; color: #e2e8f0 !important; }
    
    .card-dark-tech {
        background: rgba(30, 41, 59, 0.6);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 16px;
        box-shadow: 0 4px 20px -5px rgba(0,0,0,0.3);
        color: #e2e8f0;
    }
    
    .badge-emerald-outline {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.3);
        color: #6ee7b7;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    
    .btn-wa-share {
        background: #059669;
        border: none;
        color: white;
        border-radius: 8px;
        font-weight: 600;
        padding: 12px 24px;
        transition: all 0.3s ease;
        width: 100%;
    }
    .btn-wa-share:hover {
        background: #047857;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -5px rgba(5, 150, 105, 0.4);
        color: white;
    }

    .btn-open-maps {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #94a3b8;
        border-radius: 50px;
        font-size: 0.75rem;
        padding: 4px 16px;
        transition: all 0.2s;
    }
    .btn-open-maps:hover {
        background: rgba(16, 185, 129, 0.1);
        border-color: #34d399;
        color: #34d399;
    }
    
    .text-muted-dark { color: #94a3b8 !important; }
    .border-dark-custom { border-color: rgba(255,255,255,0.08) !important; }

    /* TRICK PETA DARK MODE TANPA API KEY */
    .map-wrapper-dark iframe {
        filter: invert(90%) hue-rotate(180deg) brightness(95%) contrast(90%);
    }
</style>

<div class="container py-5">
    <div class="row g-4">
        
        <!-- KOLOM UTAMA: DETAIL & PETA -->
        <div class="col-lg-8">
            
            <!-- CARD INFO UTAMA -->
            <div class="card card-dark-tech border-0 rounded-4 overflow-hidden mb-4">
                <div class="card-body p-4 p-md-5">
                    
                    <!-- Badge Kategori -->
                    <div class="mb-3">
                        <span class="badge-emerald-outline">
                            <i class="fas fa-tag me-1"></i> {{ $event->category->name ?? 'Umum' }}
                        </span>
                    </div>

                    <!-- Judul Acara -->
                    <h1 class="fw-bold text-white mb-3" style="line-height: 1.3;">{{ $event->title }}</h1>
                    
                    <!-- Deskripsi -->
                    <p class="lead text-muted-dark mb-4">{{ $event->description }}</p>
                    
                    <!-- Grid Info Tanggal & Lokasi -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-start gap-3 p-3 rounded-3" style="background: rgba(255,255,255,0.03);">
                                <div class="mt-1">
                                    <i class="far fa-calendar-alt fa-lg" style="color: #34d399;"></i>
                                </div>
                                <div>
                                    <small class="text-muted-dark d-block mb-1">Tanggal Pelaksanaan</small>
                                    <span class="fw-bold text-white">{{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d F Y') }}</span>
                                    <br>
                                    <small class="text-muted-dark"><i class="far fa-clock me-1"></i>{{ $event->start_time }} - Selesai</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="d-flex align-items-start gap-3 p-3 rounded-3" style="background: rgba(255,255,255,0.03);">
                                <div class="mt-1">
                                    <i class="fas fa-map-marker-alt fa-lg" style="color: #34d399;"></i>
                                </div>
                                <div>
                                    <small class="text-muted-dark d-block mb-1">Lokasi Acara</small>
                                    <span class="fw-bold text-white">{{ $event->location->name ?? '-' }}</span>
                                    <br>
                                    <small class="text-muted-dark">{{ Str::limit($event->location->address ?? '', 50) }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- ✅ CARD PETA GOOGLE MAPS DARK TECH -->
            @if($event->location && $event->location->latitude && $event->location->longitude)
            <div class="card card-dark-tech border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-transparent border-dark-custom px-4 pt-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-white mb-0">
                        <i class="fas fa-map-marked-alt me-2" style="color: #34d399;"></i>Lokasi di Peta
                    </h5>
                    <!-- Tombol Buka di Aplikasi Maps -->
                    <a href="https://www.google.com/maps?q={{ $event->location->latitude }},{{ $event->location->longitude }}" 
                       target="_blank" 
                       class="btn btn-open-maps">
                        <i class="fas fa-external-link-alt me-1"></i>Buka Maps
                    </a>
                </div>
                
                <div class="card-body p-4">
                    <!-- Wrapper Iframe dengan Border Glow Emerald -->
                    <div class="rounded-3 overflow-hidden position-relative map-wrapper-dark" 
                         style="border: 1px solid rgba(52, 211, 153, 0.3); box-shadow: 0 0 20px rgba(52, 211, 153, 0.05);">
                        
                        <iframe 
                            width="100%" 
                            height="400" 
                            style="border:0;" 
                            loading="lazy" 
                            allowfullscreen 
                            referrerpolicy="no-referrer-when-downgrade"
                            src="https://www.google.com/maps?q={{ $event->location->latitude }},{{ $event->location->longitude }}&hl=id&z=15&output=embed">
                        </iframe>
                        
                        <!-- Overlay Gradient Bawah (Opsional, biar transisi ke teks lebih halus) -->
                        <div class="position-absolute bottom-0 start-0 w-100" 
                             style="height: 40px; background: linear-gradient(to top, rgba(15, 23, 42, 0.8), transparent); pointer-events: none;"></div>
                    </div>
                    
                    <div class="mt-3 d-flex align-items-center gap-2">
                        <i class="fas fa-info-circle" style="color: #94a3b8;"></i>
                        <small style="color: #94a3b8;">Klik pin pada peta untuk melihat detail lokasi atau navigasi langsung.</small>
                    </div>
                </div>
            </div>
            @else
            <!-- State Kosong Dark Mode -->
            <div class="card card-dark-tech border-0 rounded-4 p-5 text-center">
                <i class="fas fa-map-marked-alt fa-3x mb-3 d-block opacity-25" style="color: #94a3b8;"></i>
                <p class="mb-0" style="color: #94a3b8;">Koordinat lokasi belum tersedia untuk agenda ini.</p>
            </div>
            @endif

        </div>
        
        <!-- SIDEBAR: PENYELENGGARA & SHARE -->
        <div class="col-lg-4">
            <div class="card card-dark-tech border-0 rounded-4 sticky-top" style="top: 100px;">
                <div class="card-body p-4">
                    
                    <h6 class="fw-bold text-white mb-3">Penyelenggara</h6>
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3 mb-4" style="background: rgba(255,255,255,0.03);">
                        <div class="bg-emerald-subtle rounded-circle d-flex align-items-center justify-content-center" 
                             style="width: 48px; height: 48px; background: rgba(52, 211, 153, 0.1);">
                            <i class="fas fa-building fa-lg" style="color: #34d399;"></i>
                        </div>
                        <div>
                            <span class="fw-bold text-white d-block">{{ $event->organizer ?? $event->category->name ?? 'Pemerintah Kota' }}</span>
                            <small class="text-muted-dark">OPD / Instansi Terkait</small>
                        </div>
                    </div>

                    <hr class="border-dark-custom my-4">

                    <h6 class="fw-bold text-white mb-3">Bagikan Acara</h6>
                    <div class="d-grid gap-2">
                        <a href="https://wa.me/?text={{ urlencode('Cek acara: ' . $event->title . ' - ' . route('event.show', $event->slug)) }}" 
                           class="btn btn-wa-share" target="_blank">
                            <i class="fab fa-whatsapp me-2"></i>Share via WhatsApp
                        </a>
                    </div>
                    
                    <div class="mt-3 text-center">
                        <a href="{{ url()->previous() }}" class="small text-muted-dark" style="text-decoration: none;">
                            <i class="fas fa-arrow-left me-1"></i>Kembali ke Daftar Agenda
                        </a>
                    </div>

                </div>
            </div>
        </div>
        
    </div>
</div>

@endsection