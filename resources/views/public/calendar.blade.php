@extends('layouts.app')

@section('title', 'Kalender Agenda - Balikpapan')

@section('content')

<!-- LIBRARY FULLCALENDAR -->
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>

<style>
    /* STYLE KHUSUS KALENDER LIST DARK MODE SENADA HOMEPAGE */
    .calendar-page-bg {
        background-color: #0f172a;
        min-height: 100vh;
        padding-top: 3rem;
        padding-bottom: 3rem;
    }

    .calendar-card-dark {
        background: #1e293b;
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        overflow: hidden;
    }

    /* HEADER LIST VIEW */
    .fc-toolbar-title { color: #ffffff !important; font-weight: 700 !important; font-size: 1.5rem !important; }
    
    /* TOMBOL NAVIGASI EMERALD GREEN */
    .fc-button-primary {
        background-color: #059669 !important; border-color: #059669 !important; color: white !important; transition: all 0.3s ease;
    }
    .fc-button-primary:hover, .fc-button-active { background-color: #047857 !important; border-color: #047857 !important; }

    /* ITEM DAFTAR AGENDA */
    .fc-list-day-cushion { 
        background-color: rgba(255,255,255,0.03) !important; 
        color: #34d399 !important; 
        font-weight: 600 !important;
    }
    .fc-list-event td { border-color: rgba(255,255,255,0.05) !important; }
    .fc-list-event:hover td { background-color: rgba(5, 150, 105, 0.1) !important; }
    
    /* DOT/TITIK WARNA EVENT */
    .fc-list-event-dot { border-color: #059669 !important; }
    
    /* JUDUL EVENT DI DALAM LIST */
    .fc-list-event-title a { 
        color: #ffffff !important; text-decoration: none !important; font-weight: 500 !important; transition: color 0.2s;
    }
    .fc-list-event-title a:hover { color: #34d399 !important; }

    /* KOLOM PENCARIAN DARK MODE */
    .search-input-dark {
        background-color: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        color: white;
        border-radius: 50px;
        padding: 10px 20px 10px 45px;
        width: 100%;
        transition: all 0.3s ease;
    }
    .search-input-dark:focus {
        background-color: rgba(255,255,255,0.1);
        border-color: #059669;
        color: white;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.2);
        outline: none;
    }
    .search-input-dark::placeholder { color: #64748b; }
    
    .search-icon-wrapper {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        pointer-events: none;
        transition: color 0.3s;
    }
</style>

<div class="calendar-page-bg">
    <div class="container">
        
        <!-- HEADER HALAMAN DENGAN PENCARIAN -->
        <div class="row align-items-center mb-4 g-3">
            <div class="col-md-6 d-flex align-items-center">
                <a href="{{ route('home') }}" class="btn btn-outline-light me-3 p-2 rounded-circle flex-shrink-0" title="Kembali ke Beranda" style="border-color: rgba(255,255,255,0.2);">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h3 class="fw-bold m-0 text-white">
                        <i class="fas fa-list-ul me-2" style="color: #34d399;"></i>Daftar Agenda Kota
                    </h3>
                    <small class="text-muted">Pantau seluruh kegiatan pemerintah kota dalam tampilan kolom daftar</small>
                </div>
            </div>
            
            <!-- KOLOM PENCARIAN -->
            <div class="col-md-6">
                <div class="position-relative">
                    <i class="fas fa-search search-icon-wrapper"></i>
                    <input type="text" id="agendaSearch" class="search-input-dark" placeholder="Cari judul acara, lokasi, atau deskripsi...">
                </div>
            </div>
        </div>

        <!-- WRAPPER KALENDER LIST VIEW -->
        <div class="card calendar-card-dark shadow-sm border-0">
            <div class="card-body p-4">
                <div id="calendar"></div>
                
                <!-- PESAN JIKA TIDAK ADA HASIL PENCARIAN -->
                <div id="noResults" class="text-center py-5 d-none">
                    <i class="fas fa-search-minus fa-3x mb-3" style="color: #475569;"></i>
                    <p class="text-muted m-0">Tidak ditemukan agenda yang sesuai dengan kata kunci tersebut.</p>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var noResultsEl = document.getElementById('noResults');
    
    // Ambil data event dari Laravel
    var eventsData = @json($events ?? []); 

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'listMonth', 
        locale: 'id', 
        firstDay: 1, 
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'listMonth'
        },
        buttonText: {
            today: 'Hari Ini',
            list: 'Daftar Agenda'
        },
        listDayFormat: { month: 'long', year: 'numeric' },
        listDaySideFormat: { weekday: 'long', day: 'numeric', month: 'long' },
        
        events: eventsData.map(event => ({
            title: event.title,
            start: event.event_date + 'T' + event.start_time, 
            url: '/event/' + event.slug, 
            backgroundColor: '#059669',
            borderColor: '#059669',
            // Simpan data tambahan untuk pencarian
            extendedProps: {
                location: event.location?.name || '',
                description: event.description || ''
            }
        })),
        eventClick: function(info) {
            info.jsEvent.preventDefault(); 
            window.location.href = info.event.url;
        },
        height: 'auto',
        noEventsText: 'Tidak ada agenda yang terjadwal pada periode ini.',
        
        // Callback saat render selesai (untuk inisialisasi pencarian)
        datesSet: function() {
            filterAgenda();
        }
    });

    calendar.render();

    // LOGIKA PENCARIAN REAL-TIME
    const searchInput = document.getElementById('agendaSearch');
    
    searchInput.addEventListener('input', function(e) {
        filterAgenda(e.target.value.toLowerCase());
    });

    function filterAgenda(keyword = '') {
        let visibleCount = 0;
        const events = calendar.getEvents();
        
        events.forEach(event => {
            const title = event.title.toLowerCase();
            const location = (event.extendedProps.location || '').toLowerCase();
            const desc = (event.extendedProps.description || '').toLowerCase();
            
            // Cek apakah keyword ada di judul, lokasi, atau deskripsi
            const isMatch = title.includes(keyword) || location.includes(keyword) || desc.includes(keyword);
            
            if (isMatch) {
                event.setProp('display', 'auto');
                visibleCount++;
            } else {
                event.setProp('display', 'none');
            }
        });

        // Tampilkan pesan jika tidak ada hasil
        if (visibleCount === 0 && keyword !== '') {
            noResultsEl.classList.remove('d-none');
        } else {
            noResultsEl.classList.add('d-none');
        }
    }
});
</script>

@endsection