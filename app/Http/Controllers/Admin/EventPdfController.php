<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Barryvdh\DomPDF\Facade\Pdf;

class EventPdfController extends Controller
{
    public function export(Event $event)
    {
        // Load data event beserta relasinya biar gak error pas dipanggil di view
        $event->load(['category', 'location']);
        
        // Generate PDF dari view blade
        $pdf = Pdf::loadView('admin.events.pdf', compact('event'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'dpi' => 150,
                'defaultFont' => 'sans-serif', 
                'isHtml5ParserEnabled' => true,
            ]);

        // Download otomatis dengan nama file yang rapi (spasi diganti underscore)
        $filename = 'Agenda_' . str_replace(' ', '_', $event->title) . '.pdf';
        return $pdf->download($filename);
    }
}