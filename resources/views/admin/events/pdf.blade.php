<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; color: #2D2D2D; margin: 0; padding: 40px; }
        .header { text-align: center; border-bottom: 3px solid #991b1b; padding-bottom: 15px; margin-bottom: 25px; }
        .header h1 { color: #991b1b; margin: 0; font-size: 24px; text-transform: uppercase; }
        .header p { color: #666; margin: 5px 0 0; font-size: 12px; }
        
        .info-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .info-table td { padding: 10px 0; vertical-align: top; font-size: 14px; border-bottom: 1px dashed #eee; }
        .info-table td:first-child { width: 130px; font-weight: bold; color: #450a0a; }
        
        .description-box { margin-top: 25px; padding: 15px; background: #FDFBF7; border-left: 4px solid #991b1b; font-size: 13px; line-height: 1.6; }
        
        .footer { margin-top: 50px; text-align: center; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 10px; }
        .badge-cat { display: inline-block; padding: 4px 12px; background: #991b1b; color: white; border-radius: 20px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ config('app.name', 'AGENDA BALIKPAPAN') }}</h1>
        <p>Portal Resmi Pengelolaan Agenda Kota Balikpapan</p>
    </div>

    <table class="info-table">
        <tr>
            <td>Judul Kegiatan</td>
            <td><strong style="font-size: 16px;">{{ $event->title }}</strong></td>
        </tr>
        <tr>
            <td>Kategori</td>
            <td><span class="badge-cat">{{ $event->category->name ?? 'Umum' }}</span></td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>{{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td>Waktu</td>
            <td>{{ $event->start_time }} - Selesai</td>
        </tr>
        <tr>
            <td>Lokasi</td>
            <td>{{ $event->location->name ?? '-' }}<br>
                <small style="color:#666;">{{ $event->location->address ?? '' }}</small>
            </td>
        </tr>
    </table>

    @if($event->description)
    <div class="description-box">
        <strong>Deskripsi Kegiatan:</strong><br><br>
        {{ $event->description }}
    </div>
    @endif

    <div class="footer">
        Dokumen ini dicetak secara otomatis dari sistem Agenda Balikpapan.<br>
        Tanggal cetak: {{ now()->translatedFormat('d F Y H:i') }} WIB
    </div>
</body>
</html>