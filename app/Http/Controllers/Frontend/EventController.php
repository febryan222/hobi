<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        // Mengambil data event dari database dengan status aktif (is_active = 1) dan tanggal mendatang
        $events = Event::where('is_active', 1)
                      ->where('start_date', '>=', now())
                      ->orderBy('start_date', 'asc')
                      ->paginate(6); // 6 event per halaman
                      
        return view('frontend.events.index', compact('events'));
    }
    
    public function show($id)
    {
        $event = Event::where('id', $id)
                     ->where('is_active', 1)
                     ->firstOrFail();
        
        // Increment view count
        $event->increment('view_count');
                     
        return view('frontend.events.detail', compact('event'));
    }
}