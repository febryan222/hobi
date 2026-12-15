<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Page;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // public function index()
    // {
    //     // Get featured events
    //     $featured_events = Event::where('is_featured', true)
    //         ->where('is_active', true)
    //         ->orderBy('start_date', 'desc')
    //         ->take(3)
    //         ->get();
        
    //     // Get upcoming events
    //     $upcoming_events = Event::where('start_date', '>=', now())
    //         ->where('is_active', true)
    //         ->orderBy('start_date', 'asc')
    //         ->take(4)
    //         ->get();
        
    //     // Get about page
    //     $about_page = Page::where('slug', 'tentang-hobi')->first();
        
    //     return view('frontend.pages.home', compact(
    //         'featured_events',
    //         'upcoming_events',
    //         'about_page'
    //     ));
    // }

    public function index()
    {
        $heroData = [
            'title' => 'HIMPUNAN ORKES BARISAN INDONESIA (HOBI)',
            'subtitle' => 'Organisasi Nasional yang berfokus pada Pengembangan Ekosistem Orkes Barisan (Marching Band)',
            'description' => 'HOBI hadir sebagai ruang kolaborasi nasional untuk mendorong pertumbuhan orkes barisan (marching band) Indonesia secara sehat, terstruktur, dan berkelanjutan.'
        ];

        $roles = [
            [
                'icon' => 'fa-calendar-alt',
                'title' => 'Menyelenggarakan Event',
                'description' => 'Menyelenggarakan event dan program resmi HOBI'
            ],
            [
                'icon' => 'fa-handshake',
                'title' => 'Kemitraan Strategis',
                'description' => 'Bekerja sama dengan Event Organizer daerah melalui skema kemitraan'
            ],
            [
                'icon' => 'fa-gavel',
                'title' => 'Sistem & Standar',
                'description' => 'Menyediakan sistem lomba dan dewan juri sesuai standar'
            ],
            [
                'icon' => 'fa-shield-alt',
                'title' => 'Integritas Penjurian',
                'description' => 'Mengelola dan menjaga kualitas penjurian serta integritas proses penilaian'
            ],
            [
                'icon' => 'fa-graduation-cap',
                'title' => 'Pengembangan SDM',
                'description' => 'Mendukung pengembangan sumber daya manusia melalui program edukasi'
            ]
        ];

        $events = [
            [
                'type' => 'Event Resmi HOBI',
                'description' => 'Kegiatan yang diselenggarakan langsung oleh HOBI, dengan sistem lomba dan penjurian di bawah kendali organisasi.',
                'icon' => 'fa-star',
                'color' => '#1E40AF'
            ],
            [
                'type' => 'Event Mitra HOBI',
                'description' => 'Kegiatan yang diselenggarakan oleh Event Organizer daerah dalam kemitraan dan kurasi HOBI, dengan dukungan sistem, juri, dan standar yang ditetapkan.',
                'icon' => 'fa-handshake',
                'color' => '#10B981'
            ]
        ];

        return view('frontend.home.index', compact('heroData', 'roles', 'events'));
    }
}