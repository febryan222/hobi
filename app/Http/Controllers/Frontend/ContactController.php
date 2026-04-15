<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormMail;

class ContactController extends Controller
{
    // Data informasi kontak (bisa juga diambil dari database)
    private $contactInfo = [
        'email' => 'orkesbarisanindonesia@gmail.com',
        'phone' => '+62 21 1234 5678',
        'address' => 'Jl. Merdeka No. 123, Jakarta Pusat, DKI Jakarta 10110',
        'working_hours' => 'Senin - Jumat: 09.00 - 17.00 WIB',
        'social_media' => [
            'facebook' => 'https://facebook.com/hobi',
            'instagram' => 'https://instagram.com/hobi',
            'youtube' => 'https://youtube.com/hobi',
            'twitter' => 'https://twitter.com/hobi',
        ]
    ];

    public function index()
    {
        return view('frontend.contact.index', [
            'contactInfo' => $this->contactInfo
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        try {
            \Log::info('Attempting to send email to: febryanadityapermana@gmail.com');
            \Log::info('Data:', $validated);
            
            Mail::to('febryanadityapermana@gmail.com')
                ->send(new ContactFormMail($validated));
            
            \Log::info('Email sent successfully!');
            
            return back()->with('success', 'Pesan berhasil dikirim!');
            
        } catch (\Exception $e) {
            \Log::error('Email failed to send: ' . $e->getMessage());
            \Log::error('Error trace:', ['exception' => $e]);
            
            return back()->with('error', 'Gagal mengirim pesan: ' . $e->getMessage());
        }
    }

    // Halaman FAQ
    public function faq()
    {
        return view('frontend.contact.faq');
    }

    // Halaman Lokasi
    public function location()
    {
        return view('frontend.contact.location');
    }
}