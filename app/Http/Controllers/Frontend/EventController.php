<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::where('is_active', 1)
                      ->orderByDesc('is_featured')
                      ->orderByDesc('start_date')
                      ->paginate(6);
                      
        return view('frontend.events.index', compact('events'));
    }
    
    public function show($id)
    {
        $event = Event::where('id', $id)
                     ->where('is_active', 1)
                     ->firstOrFail();
        
        // Increment view count
        $event->increment('view_count');
                     
        return view('frontend.events.show', compact('event'));
    }
}