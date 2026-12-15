<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Page;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Partnership;
use App\Models\SiteSetting;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin HOBI',
            'email' => 'admin@hobi.or.id',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        // Create default pages from PDF content
        $this->createDefaultPages();
        
        // Create sample events
        $this->createSampleEvents();
        
        // Create sample galleries
        $this->createSampleGalleries();
        
        // Create sample partnerships
        $this->createSamplePartnerships();
        
        // Create site settings
        $this->createSiteSettings();
    }

    private function createDefaultPages(): void
    {
        $pages = [
            [
                'slug' => 'tentang-hobi',
                'title' => 'Tentang HOBI',
                'content' => $this->getAboutContent(),
                'meta_title' => 'Tentang HOBI - Himpunan Orkes Barisan Indonesia',
                'meta_description' => 'HOBI adalah organisasi nasional yang berfokus pada pengembangan ekosistem orkes barisan (marching band) di Indonesia',
                'order' => 1,
            ],
            [
                'slug' => 'sejarah-hobi',
                'title' => 'Sejarah HOBI',
                'content' => $this->getHistoryContent(),
                'meta_title' => 'Sejarah Berdirinya HOBI',
                'meta_description' => 'Sejarah panjang berdirinya Himpunan Orkes Barisan Indonesia',
                'order' => 2,
            ],
            [
                'slug' => 'struktur-organisasi',
                'title' => 'Struktur Organisasi',
                'content' => $this->getStructureContent(),
                'meta_title' => 'Struktur Organisasi HOBI',
                'meta_description' => 'Struktur kepengurusan Himpunan Orkes Barisan Indonesia',
                'order' => 3,
            ],
            [
                'slug' => 'bidang-program',
                'title' => 'Bidang & Program',
                'content' => $this->getProgramsContent(),
                'meta_title' => 'Bidang & Program HOBI',
                'meta_description' => 'Program dan bidang kerja HOBI dalam pengembangan orkes barisan',
                'order' => 4,
            ],
        ];

        foreach ($pages as $page) {
            Page::create($page);
        }
    }

    private function createSampleEvents(): void
    {
        $events = [
            [
                'title' => 'Kejuaraan Nasional Marching Band 2024',
                'type' => 'official',
                'description' => 'Kejuaraan nasional marching band tingkat nasional...',
                'start_date' => '2024-08-15',
                'end_date' => '2024-08-17',
                'location' => 'Jakarta International Stadium',
                'is_featured' => true,
                'image' => 'events/national-championship.jpg',
            ],
            [
                'title' => 'Marching Band Festival Jawa Barat',
                'type' => 'partner',
                'description' => 'Festival marching band regional Jawa Barat...',
                'start_date' => '2024-09-10',
                'end_date' => '2024-09-12',
                'location' => 'Bandung',
                'organizer' => 'Event Organizer Jawa Barat',
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }
    }

    private function createSampleGalleries(): void
    {
        $galleries = [
            [
                'title' => 'Pembukaan Kejuaraan Nasional 2023',
                'category' => 'official_event',
                'description' => 'Momentum pembukaan kejuaraan nasional...',
                'image_path' => 'galleries/opening-ceremony.jpg',
            ],
            [
                'title' => 'Pelatihan Juri Nasional',
                'category' => 'education',
                'description' => 'Pelatihan untuk dewan juri nasional...',
                'image_path' => 'galleries/juri-training.jpg',
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::create($gallery);
        }
    }

    private function createSamplePartnerships(): void
    {
        $partnerships = [
            [
                'name' => 'Kementerian Pemuda dan Olahraga',
                'type' => 'national',
                'description' => 'Mitra strategis dalam pengembangan marching band nasional',
                'website' => 'https://kemenpora.go.id',
                'logo' => 'partnerships/kemenpora.png',
            ],
            [
                'name' => 'Asian Marching Band Confederation',
                'type' => 'international',
                'description' => 'Organisasi marching band tingkat Asia',
                'website' => 'https://asianmarchingband.org',
                'logo' => 'partnerships/ambc.png',
            ],
        ];

        foreach ($partnerships as $partnership) {
            Partnership::create($partnership);
        }
    }

    private function createSiteSettings(): void
    {
        $settings = [
            [
                'key' => 'site_name',
                'value' => 'HOBI - Himpunan Orkes Barisan Indonesia',
                'type' => 'text',
                'group' => 'general',
                'label' => 'Nama Situs',
                'order' => 1,
            ],
            [
                'key' => 'site_description',
                'value' => 'Organisasi Nasional yang berfokus pada Pengembangan Ekosistem Orkes Barisan (Marching Band)',
                'type' => 'textarea',
                'group' => 'general',
                'label' => 'Deskripsi Situs',
                'order' => 2,
            ],
            [
                'key' => 'contact_email',
                'value' => 'info@hobi.or.id',
                'type' => 'email',
                'group' => 'contact',
                'label' => 'Email Kontak',
                'order' => 1,
            ],
            [
                'key' => 'site_logo',
                'value' => 'logo-hobi.png',
                'type' => 'image',
                'group' => 'appearance',
                'label' => 'Logo Situs',
                'order' => 1,
            ],
            [
                'key' => 'facebook_url',
                'value' => 'https://facebook.com/hobi.indonesia',
                'type' => 'text',
                'group' => 'social',
                'label' => 'Facebook',
                'order' => 1,
            ],
            [
                'key' => 'instagram_url',
                'value' => 'https://instagram.com/hobi.indonesia',
                'type' => 'text',
                'group' => 'social',
                'label' => 'Instagram',
                'order' => 2,
            ],
            [
                'key' => 'youtube_url',
                'value' => 'https://youtube.com/@hobi.indonesia',
                'type' => 'text',
                'group' => 'social',
                'label' => 'YouTube',
                'order' => 3,
            ],
        ];

        foreach ($settings as $setting) {
            SiteSetting::create($setting);
        }
    }

    private function getAboutContent(): string
    {
        return '<h2>Himpunan Orkes Barisan Indonesia (HOBI)</h2>
        <p>Himpunan Orkes Barisan Indonesia (HOBI) adalah organisasi nasional yang bergerak di bidang orkes barisan, yaitu aktivitas musik kolektif yang disajikan dalam formasi barisan atau pergerakan terstruktur, yang dalam praktiknya dikenal secara luas sebagai marching band dan drum band.</p>
        <p>HOBI dibentuk sebagai ruang kolaborasi untuk memperkuat ekosistem orkes barisan di Indonesia melalui pendekatan yang terstruktur, inklusif, dan berkelanjutan.</p>';
    }

    private function getHistoryContent(): string
    {
        return '<h2>Sejarah Berdirinya HOBI</h2>
        <p>Himpunan Orkes Barisan Indonesia (HOBI) lahir dari proses kolaborasi panjang para pelaku kegiatan orkes barisan dan marching band di Indonesia...</p>';
    }

    private function getStructureContent(): string
    {
        return '<h2>Struktur Organisasi HOBI</h2>
        <p>Struktur organisasi Himpunan Orkes Barisan Indonesia (HOBI) disusun dan ditetapkan sesuai dengan akta pendirian organisasi sebagai dasar tata kelola dan pelaksanaan kegiatan.</p>';
    }

    private function getProgramsContent(): string
    {
        return '<h2>Bidang & Program HOBI</h2>
        <p>Himpunan Orkes Barisan Indonesia (HOBI) menjalankan berbagai bidang dan program sebagai bagian dari fungsi operasional organisasi untuk mendukung pengembangan ekosistem orkes barisan di Indonesia.</p>';
    }
}