<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Partnership;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Check if user is admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
        
        $stats = [
            'pages' => Page::count(),
            'events' => Event::count(),
            'galleries' => Gallery::count(),
            'partnerships' => Partnership::count(),
        ];
        
        $recent_events = Event::latest()->take(5)->get();
        
        return view('admin.dashboard', compact('stats', 'recent_events'));
    }
}