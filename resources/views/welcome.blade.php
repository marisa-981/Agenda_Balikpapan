<!DOCTYPE html>
<html>
<head><title>Agenda Balikpapan</title></head>
<body>
    <h1>Selamat Datang di Agenda Balikpapan</h1>
    <form action="{{ route('home') }}" method="GET">
        <input type="text" name="search" placeholder="Cari kegiatan...">
        <button>Cari</button>
    </form>
    
    @foreach(\App\Models\Event::where('is_active', true)->get() as $event)
        <div>
            <h3>{{ $event->title }}</h3>
            <p>{{ $event->event_date }} di {{ $event->location->name }}</p>
        </div>
    @endforeach
</body>
</html>