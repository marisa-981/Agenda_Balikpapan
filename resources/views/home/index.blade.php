@extends('layouts.app')

@section('title', 'Beranda - Agenda Balikpapan')

@section('content')

<!-- STYLE KHUSUS TEMA DARK NAVY & EMERALD TECH -->
<style>
    /* BACKGROUND GELAP DENGAN GRID HALUS */
    .bg-dark-navy-tech {
        background-color: #0f172a;
        background-image: 
            linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
        background-size: 40px 40px;
        color: #f8fafc;
        position: relative;
        overflow-x: hidden;
        min-height: calc(100vh - 80px);
        padding-top: 60px;
        padding-bottom: 80px;
    }

    /* EFEK GLOW HIJAU DI BELAKANG */
    .bg-dark-navy-tech::before {
        content: '';
        position: absolute;
        top: -20%; right: -10%;
        width: 800px; height: 800px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.12) 0%, transparent 70%);
        z-index: 0; pointer-events: none;
    }

    .hero-content { position: relative; z-index: 1; }

    /* TYPOGRAPHY HEADER */
    .hero-title-tech {
        font-size: 3.8rem; font-weight: 800; line-height: 1.1;
        letter-spacing: -0.02em; margin-bottom: 1.5rem; color: #ffffff;
    }
    .text-emerald-glow {
        color: #34d399; text-shadow: 0 0 40px rgba(52, 211, 153, 0.3);
    }

    /* BADGE STATUS TECH */
    .badge-tech-emerald {
        background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3);
        color: #6ee7b7; padding: 6px 16px; border-radius: 50px; font-size: 0.85rem;
        font-weight: 600; display: inline-flex; align-items: center; gap: 8px; margin-bottom: 24px;
        backdrop-filter: blur(4px);
    }
    .badge-dot-emerald {
        width: 8px; height: 8px; background-color: #10b981; border-radius: 50%;
        box-shadow: 0 0 8px #10b981; animation: pulse-emerald 2s infinite;
    }
    @keyframes pulse-emerald {
        0% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.6; transform: scale(1.2); }
        100% { opacity: 1; transform: scale(1); }
    }

    /* TOMBOL MODERN DARK */
    .btn-tech-emerald {
        background-color: #059669; border: 1px solid #059669; color: white;
        padding: 12px 32px; border-radius: 8px; font-weight: 600; transition: all 0.3s ease;
    }
    .btn-tech-emerald:hover {
        background-color: #047857; border-color: #047857; transform: translateY(-2px);
        box-shadow: 0 10px 20px -5px rgba(5, 150, 105, 0.4); color: white;
    }
    .btn-tech-outline-white {
        background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.2);
        color: #f8fafc; padding: 12px 32px; border-radius: 8px; font-weight: 600; transition: all 0.3s ease;
    }
    .btn-tech-outline-white:hover {
        background: rgba(255, 255, 255, 0.1); border-color: #34d399; color: #34d399;
    }

    /* STATISTIK CARD GLASSMORPHISM */
    .stat-card-tech-navy {
        background: rgba(30, 41, 59, 0.6); backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px;
        padding: 24px; text-align: center; transition: all 0.3s ease;
    }
    .stat-card-tech-navy:hover {
        transform: translateY(-5px); border-color: rgba(16, 185, 129, 0.4);
        background: rgba(30, 41, 59, 0.8); box-shadow: 0 10px 30px -10px rgba(16, 185, 129, 0.15);
    }
    .stat-number-tech { font-size: 2.5rem; font-weight: 800; color: #ffffff; margin-bottom: 5px; line-height: 1; }
    .stat-label-tech { color: #94a3b8; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.1em; }

    /* SEARCH BOX DARK MODE */
    .search-box-tech-navy {
        background: rgba(30, 41, 59, 0.8); border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px; padding: 20px; backdrop-filter: blur(10px);
    }
    .form-control-tech-navy {
        background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.1);
        color: #f8fafc; border-radius: 8px;
    }
    .form-control-tech-navy:focus {
        background: rgba(15, 23, 42, 0.8); border-color: #059669; color: white;
        box-shadow: 0 0 0 2px rgba(5, 150, 105, 0.2);
    }
    .form-control-tech-navy::placeholder { color: #64748b; }
    
    .form-select-tech-navy {
        background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.1);
        color: #f8fafc; border-radius: 8px;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2394a3b8' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
    }
    .form-select-tech-navy:focus { border-color: #059669; color: white; box-shadow: 0 0 0 2px rgba(5, 150, 105, 0.2); }
    .form-select-tech-navy option { background-color: #0f172a; color: #f8fafc; }

    /* ========================================== */
    /* STYLE BARU UNTUK KARTU AGENDA (CARD VIEW)  */
    /* ========================================== */
    .agenda-card {
        background-color: #1e293b; border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 16px; padding: 1.5rem; height: 100%; transition: all 0.3s ease;
        position: relative; overflow: hidden; display: flex; flex-direction: column;
    }
    .agenda-card:hover {
        transform: translateY(-5px); border-color: #059669;
        box-shadow: 0 10px 30px rgba(5, 150, 105, 0.15);
    }

    /* STATUS BADGE DINAMIS */
    .status-badge {
        font-size: 0.7rem; font-weight: 700; letter-spacing: 1px;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .status-open { color: #34d399; }
    .status-closed { color: #94a3b8; }
    
    .dot-indicator { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
    .dot-open { background-color: #34d399; box-shadow: 0 0 8px #34d399; }
    .dot-closed { background-color: #94a3b8; }

    .card-title-agenda {
        font-size: 1.2rem; font-weight: 700; color: #ffffff;
        margin: 1.5rem 0 1rem 0; line-height: 1.4; flex-grow: 1;
    }
    .info-row {
        display: flex; align-items: flex-start; margin-bottom: 0.8rem;
        color: #cbd5e1; font-size: 0.9rem;
    }
    .info-row i { width: 20px; color: #059669; margin-right: 10px; margin-top: 3px; }

    .btn-detail-outline {
        border: 1px solid rgba(52, 211, 153, 0.3); color: #34d399;
        background: transparent; border-radius: 8px; padding: 8px 16px;
        font-size: 0.85rem; font-weight: 600; transition: all 0.3s;
        text-decoration: none; display: inline-flex; align-items: center;
        gap: 8px; margin-top: auto; width: fit-content;
    }
    .btn-detail-outline:hover {
        background: rgba(52, 211, 153, 0.1); border-color: #34d399; color: #ffffff;
    }

    .btn-see-all-container { text-align: center; margin-top: 3rem; }
    .btn-see-all {
        background: transparent; border: 1px solid rgba(255, 255, 255, 0.2);
        color: #ffffff; border-radius: 50px; padding: 12px 32px;
        font-weight: 600; transition: all 0.3s; display: inline-flex;
        align-items: center; gap: 10px; text-decoration: none;
    }
    .btn-see-all:hover { background: #ffffff; color: #0f172a; border-color: #ffffff; }
</style>

<div class="bg-dark-navy-tech">
    <!-- ========================================== -->
    <!-- HERO SECTION (TETAP SAMA SEPERTI SEBELUMNYA) -->
    <!-- ========================================== -->
    <section class="py-5 mt-4">
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="mb-4">
                        <span class="badge-tech-emerald">
                            <span class="badge-dot-emerald"></span> Sistem Agenda Digital Aktif
                        </span>
                    </div>
                    <h1 class="hero-title-tech">
                        Pusat Informasi<br>
                        <span class="text-emerald-glow">Agenda Kota Balikpapan</span>
                    </h1>
                    <p class="lead mb-5" style="color: #94a3b8; max-width: 90%;">
                        Kelola dan pantau seluruh kegiatan pemerintah kota secara real-time. Akses jadwal, lokasi, dan detail acara dalam satu platform terintegrasi.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="#daftar-acara" class="btn btn-tech-emerald">
                            <i class="fas fa-calendar-alt me-2"></i>Lihat Agenda
                        </a>
                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-tech-outline-white">
                                <i class="fas fa-arrow-right me-2"></i>Masuk Penyelenggara
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-tech-outline-white">
                                <i class="fas fa-sign-in-alt me-2"></i>Masuk Penyelenggara
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- STATISTIK GLASSMORPHISM (TETAP SAMA)       -->
    <!-- ========================================== -->
    <section class="pb-5" style="margin-top: -20px; position: relative; z-index: 2;">
        <div class="container">
            <div class="row g-4">
                <div class="col-6 col-md-3">
                    <div class="stat-card-tech-navy">
                        <div class="stat-number-tech">{{ $events->total() ?? '0' }}</div>
                        <div class="stat-label-tech">Total Agenda</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card-tech-navy">
                        <div class="stat-number-tech">{{ \App\Models\Location::count() }}</div>
                        <div class="stat-label-tech">Lokasi Tersedia</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card-tech-navy">
                        <div class="stat-number-tech">{{ \App\Models\Category::count() }}</div>
                        <div class="stat-label-tech">Kategori Acara</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card-tech-navy">
                        <div class="stat-number-tech">{{ \Carbon\Carbon::now()->format('d') }}</div>
                        <div class="stat-label-tech">Hari Ini</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- DAFTAR AGENDA (DIUBAH JADI CARD VIEW)      -->
    <!-- ========================================== -->
    <section id="daftar-acara" class="py-5">
        <div class="container hero-content">
            
            <!-- FITUR PENCARIAN DARK (TETAP SAMA) -->
            <div class="search-box-tech-navy mb-5">
                <form method="GET" action="{{ route('home') }}">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold" style="color: #94a3b8;">Kategori / OPD</label>
                            <select name="category_id" class="form-select form-select-tech-navy">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold" style="color: #94a3b8;">Tanggal Awal</label>
                            <input type="date" name="date_start" class="form-control form-control-tech-navy" value="{{ request('date_start') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold" style="color: #94a3b8;">Tanggal Akhir</label>
                            <input type="date" name="date_end" class="form-control form-control-tech-navy" value="{{ request('date_end') }}">
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-tech-emerald w-100">
                                <i class="fas fa-search me-1"></i> Cari
                            </button>
                            <a href="{{ route('home') }}" class="btn btn-tech-outline-white px-3" title="Reset">
                                <i class="fas fa-sync-alt"></i>
                            </a>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control form-control-tech-navy" 
                                       placeholder="Cari nama kegiatan..." value="{{ request('search') }}">
                                <button class="btn btn-tech-outline-white" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- HEADER BAGIAN AGENDA -->
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="fw-bold text-white mb-1">Jadwal Agenda Terkini</h2>
                    <p class="mb-0" style="color: #94a3b8;">Daftar kegiatan resmi Pemerintah Kota Balikpapan</p>
                </div>
            </div>

            <!-- ✅ GRID KARTU AGENDA (PENGGANTI TABEL) -->
            <div class="row g-4">
                @forelse($events as $event)
                    {{-- LOGIKA STATUS OTOMATIS BERDASARKAN TANGGAL --}}
                    @php
                        $eventDate = \Carbon\Carbon::parse($event->event_date);
                        $isOpen = $eventDate->isToday() || $eventDate->isFuture();
                        
                        $statusClass = $isOpen ? 'status-open' : 'status-closed';
                        $dotClass = $isOpen ? 'dot-open' : 'dot-closed';
                        $statusText = $isOpen ? 'DIBUKA' : 'BELUM DIBUKA';
                    @endphp

                    <div class="col-md-6 col-lg-4">
                        <div class="agenda-card">
                            <!-- Header Kartu: Label & Status -->
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-uppercase fw-bold small" style="color: #059669; letter-spacing: 1px;">AGENDA</span>
                                <span class="status-badge {{ $statusClass }}">
                                    <span class="dot-indicator {{ $dotClass }}"></span> {{ $statusText }}
                                </span>
                            </div>

                            <!-- Judul Event -->
                            <h3 class="card-title-agenda">{{ $event->title }}</h3>

                            <!-- Detail Info -->
                            <div class="info-row">
                                <i class="far fa-calendar-alt"></i>
                                <span>{{ $eventDate->translatedFormat('d M Y') }}</span>
                            </div>
                            
                            @if($event->start_time)
                            <div class="info-row">
                                <i class="far fa-clock"></i>
                                <span>{{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }} WITA</span>
                            </div>
                            @endif

                            <div class="info-row">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>{{ Str::limit($event->location->name ?? '-', 30) }}</span>
                            </div>

                            <!-- Tombol Detail -->
                            <a href="{{ route('event.show', $event->slug) }}" class="btn-detail-outline">
                                <i class="far fa-question-circle"></i> Detail
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="p-5 rounded-4 text-center" style="background: rgba(30, 41, 59, 0.4); border: 1px dashed rgba(255,255,255,0.1);">
                            <i class="fas fa-folder-open fa-3x mb-3 d-block opacity-25" style="color: #94a3b8;"></i>
                            <p class="mb-0" style="color: #94a3b8;">Belum ada agenda yang terjadwal saat ini.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- TOMBOL LIHAT SELURUH AGENDA -->
            <div class="btn-see-all-container">
                <a href="{{ route('calendar') }}" class="btn-see-all">
                    Lihat Seluruh Agenda <i class="fas fa-arrow-right"></i>
                </a>
            </div>

        </div>
    </section>
</div>

@endsection