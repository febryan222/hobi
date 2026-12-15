<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Event;
use App\Models\Partnership;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Tentang HOBI
     */
    public function index()
    {
        // Get about page from database if exists
        $page = Page::where('slug', 'tentang-hobi')->where('is_published', true)->first();
        
        // If no page in database, use default content
        if (!$page) {
            $page = (object) [
                'title' => 'Tentang HOBI',
                'content' => $this->getDefaultAboutContent(),
                'meta_title' => 'Tentang HOBI - Himpunan Orkes Barisan Indonesia',
                'meta_description' => 'HOBI adalah organisasi nasional yang berfokus pada pengembangan ekosistem orkes barisan (marching band) di Indonesia',
            ];
        }
        
        return view('frontend.pages.about', compact('page'));
    }

    /**
     * Sejarah HOBI
     */
    public function history()
    {
        $page = Page::where('slug', 'sejarah-hobi')->where('is_published', true)->first();
        
        if (!$page) {
            $page = (object) [
                'title' => 'Sejarah HOBI',
                'content' => $this->getDefaultHistoryContent(),
                'meta_title' => 'Sejarah HOBI - Himpunan Orkes Barisan Indonesia',
                'meta_description' => 'Sejarah berdirinya Himpunan Orkes Barisan Indonesia',
            ];
        }
        
        return view('frontend.pages.history', compact('page'));
    }

    /**
     * Timeline HOBI
     */
    public function timeline()
    {
        $timeline_data = [
            ['year' => '2017', 'title' => 'Awal Kolaborasi', 'description' => 'Sejumlah pelaku kegiatan orkes barisan mulai membangun kolaborasi dalam penyelenggaraan event, program pengembangan, serta kerja sama lintas daerah.'],
            ['year' => '2018-2019', 'title' => 'Penguatan Jaringan dan Program', 'description' => 'Kolaborasi berkembang melalui keterlibatan berbagai Event Organizer dan komunitas di sejumlah daerah.'],
            ['year' => '2020-2022', 'title' => 'Adaptasi dan Inisiatif Daring', 'description' => 'Pandemi mendorong perubahan signifikan. HOBI terlibat dalam Asian Virtual Championship dan Asian Music Games.'],
            ['year' => '2024', 'title' => 'Pembentukan Organisasi Nasional', 'description' => 'HOBI secara resmi dideklarasikan pada 18 Oktober 2024 di Yogyakarta sebagai wadah kolaborasi nasional.'],
        ];
        
        return view('frontend.pages.timeline', compact('timeline_data'));
    }

    /**
     * Struktur Organisasi
     */
    public function structure()
    {
        $structure = [
            'pengawas' => [
                'name' => 'Sehat Kurniawan Saiman',
                'position' => 'Pengawas',
                'description' => 'Melakukan pengawasan terhadap pelaksanaan kebijakan, tata kelola organisasi, serta penggunaan kewenangan pengurus agar berjalan sesuai akta pendirian dan tujuan organisasi.',
            ],
            'ketua_umum' => [
                'name' => 'Nancy Sambow',
                'position' => 'Ketua Umum',
                'description' => 'Memimpin organisasi secara keseluruhan, menetapkan arah kebijakan strategis, serta mewakili HOBI dalam hubungan internal maupun eksternal.',
            ],
            'wakil_ketua' => [
                [
                    'name' => 'Ibar Budi Cahyono',
                    'position' => 'Wakil Ketua I (Event)',
                    'description' => 'Mengkoordinasikan perencanaan dan pelaksanaan event resmi HOBI serta kerja sama event mitra.',
                ],
                [
                    'name' => 'Ginanjar Kamil',
                    'position' => 'Wakil Ketua II (Penjurian)',
                    'description' => 'Mengkoordinasikan pengembangan dan pelaksanaan sistem penjurian HOBI, termasuk standar penilaian dan mekanisme kerja dewan juri.',
                ],
                [
                    'name' => 'Shindu Saksono',
                    'position' => 'Wakil Ketua III (Administrasi Sistem)',
                    'description' => 'Mengelola dan mengkoordinasikan sistem administrasi serta pendukung digital organisasi.',
                ],
            ],
            'sekretaris' => [
                'name' => 'Nyoman Yudhana',
                'position' => 'Sekretaris',
                'description' => 'Mengelola administrasi organisasi, korespondensi resmi, dokumentasi, dan pencatatan keputusan organisasi.',
            ],
            'bendahara' => [
                'name' => 'Nur Rahmansyah',
                'position' => 'Bendahara',
                'description' => 'Mengelola keuangan organisasi secara transparan dan akuntabel sesuai ketentuan yang berlaku.',
            ],
        ];
        
        return view('frontend.pages.structure', compact('structure'));
    }

    /**
     * Bidang & Program
     */
    public function program()
    {
        $programs = [
            [
                'title' => 'Event & Kompetisi',
                'icon' => 'fas fa-calendar-alt',
                'description' => 'Perencanaan, penyelenggaraan, dan koordinasi kegiatan lomba yang berada di bawah payung HOBI, baik yang diselenggarakan langsung oleh HOBI maupun yang dilaksanakan melalui kerja sama dengan Event Organizer daerah.',
                'color' => 'primary',
            ],
            [
                'title' => 'Penjuran & Kualitas',
                'icon' => 'fas fa-gavel',
                'description' => 'Pengembangan dan penerapan sistem penjuran HOBI, termasuk standar penilaian, mekanisme kerja dewan juri, serta penjagaan integritas proses penilaian.',
                'color' => 'success',
            ],
            [
                'title' => 'Edukasi & Pengembangan',
                'icon' => 'fas fa-graduation-cap',
                'description' => 'Kegiatan edukasi, pelatihan, dan pengembangan kapasitas sumber daya manusia di bidang orkes barisan.',
                'color' => 'warning',
            ],
        ];
        
        return view('frontend.pages.program', compact('programs'));
    }

    /**
     * Kemitraan
     */
    public function partnership()
    {
        // Get partnerships from database
        $national_partnerships = Partnership::where('type', 'national')
            ->where('is_active', true)
            ->orderBy('order')
            ->get();
            
        $international_partnerships = Partnership::where('type', 'international')
            ->where('is_active', true)
            ->orderBy('order')
            ->get();
        
        // If no data in database, use sample data
        if ($national_partnerships->isEmpty()) {
            $national_partnerships = collect([
                (object) [
                    'name' => 'Kementerian Pemuda dan Olahraga',
                    'description' => 'Mitra strategis dalam pengembangan marching band nasional',
                    'logo' => null,
                    'website' => 'https://kemenpora.go.id',
                ],
                (object) [
                    'name' => 'Dinas Pendidikan Provinsi Jawa Barat',
                    'description' => 'Kerja sama dalam pengembangan ekstrakurikuler marching band sekolah',
                    'logo' => null,
                    'website' => '#',
                ],
            ]);
        }
        
        if ($international_partnerships->isEmpty()) {
            $international_partnerships = collect([
                (object) [
                    'name' => 'Asian Marching Band Confederation (AMBC)',
                    'description' => 'Organisasi marching band tingkat Asia',
                    'logo' => null,
                    'website' => 'https://asianmarchingband.org',
                ],
            ]);
        }
        
        return view('frontend.pages.partnership', compact('national_partnerships', 'international_partnerships'));
    }

    /**
     * Default About Content
     */
    private function getDefaultAboutContent()
    {
        return '<h2>Himpunan Orkes Barisan Indonesia (HOBI)</h2>
        <p>Himpunan Orkes Barisan Indonesia (HOBI) adalah organisasi nasional yang bergerak di bidang orkes barisan, yaitu aktivitas musik kolektif yang disajikan dalam formasi barisan atau pergerakan terstruktur, yang dalam praktiknya dikenal secara luas sebagai marching band dan drum band.</p>
        <p>HOBI dibentuk sebagai ruang kolaborasi untuk memperkuat ekosistem orkes barisan di Indonesia melalui pendekatan yang terstruktur, inklusif, dan berkelanjutan.</p>
        
        <h3>Latar Belakang</h3>
        <p>Perkembangan kegiatan orkes barisan di Indonesia tumbuh dengan beragam karakter, bentuk, dan penyelenggaraan di berbagai daerah. Kondisi ini memerlukan wadah yang mampu menjembatani kebutuhan koordinasi, standardisasi, serta pengembangan kualitas kegiatan tanpa menghilangkan kekhasan lokal.</p>
        <p>HOBI hadir untuk menjawab kebutuhan tersebut dengan membangun sistem, standar, dan mekanisme kerja yang dapat digunakan bersama oleh berbagai pemangku kepentingan, baik dalam penyelenggaraan event, penjuran, maupun pengembangan sumber daya manusia.</p>
        
        <h3>Mandat dan Peran</h3>
        <p>Dalam menjalankan mandat organisasinya, HOBI berperan untuk:</p>
        <ul>
            <li>Menyelenggaraan program dan event resmi HOBI</li>
            <li>Membangun kemitraan dengan Event Organizer dan komunitas daerah</li>
            <li>Mengembangkan dan menjaga sistem serta standar penjuran</li>
            <li>Mendukung peningkatan kualitas kegiatan dan sumber daya manusia melalui program edukasi dan pengembangan</li>
            <li>Melakukan kurasi kegiatan dan hasil lomba sesuai kebijakan organisasi</li>
        </ul>
        
        <h3>Pendekatan Organisasi</h3>
        <p>HOBI menjalankan pendekatan kolaboratif dan terbuka, dengan menghormati keberagaman bentuk kegiatan serta kreativitas daerah. Setiap kerja sama dan program dikembangkan dengan prinsip transparansi, konsistensi standar, dan keberlanjutan jangka panjang.</p>
        
        <h3>Legalitas</h3>
        <p>HOBI merupakan organisasi berbadan hukum yang didirikan dan dijalankan sesuai dengan ketentuan peraturan perundang-undangan yang berlaku di Indonesia, dengan struktur kepengurusan dan mekanisme kerja yang ditetapkan berdasarkan akta pendirian organisasi.</p>';
    }

    /**
     * Default History Content
     */
    private function getDefaultHistoryContent()
    {
        return '<h2>Sejarah Berdirinya HOBI</h2>
        <p>Himpunan Orkes Barisan Indonesia (HOBI) lahir dari proses kolaborasi panjang para pelaku kegiatan orkes barisan dan marching band di Indonesia. Jaringan kerja sama ini telah terbangun sejak tahun 2017, terutama melalui keterlibatan berbagai Event Organizer dan pelaku kegiatan dalam penyelenggaraan kompetisi dan program pengembangan di tingkat nasional maupun internasional.</p>
        
        <p>Dalam perjalanannya, kolaborasi tersebut juga terhubung dengan organisasi internasional Asian Marching Band Confederation (AMBC), khususnya dalam penyelenggaraan kegiatan kompetisi, pelatihan juri, dan program pengembangan kapasitas. Pada periode ini, berbagai inisiatif dilakukan untuk mendukung Event Organizer dan komunitas marching band di Indonesia, termasuk pelaksanaan kegiatan secara daring pada masa pandemi.</p>
        
        <p>Pengalaman tersebut kemudian mendorong para pelaku kegiatan untuk membentuk sebuah organisasi nasional yang terdaftar secara resmi di Indonesia, guna memperkuat koordinasi, sistem, dan keberlanjutan kerja sama yang telah berjalan. Proses ini berujung pada pendirian Himpunan Orkes Barisan Indonesia (HOBI) sebagai organisasi berbadan hukum.</p>
        
        <p>HOBI secara resmi dideklaraskan pada tanggal 18 Oktober 2024 di Yogyakarta sebagai wadah kolaborasi nasional bagi pengembangan ekosistem orkes barisan dan marching band di Indonesia. Sejak berdiri, HOBI berkomitmen untuk menjalankan perannya melalui pendekatan kolaboratif, terstruktur, dan adaptif terhadap dinamika kegiatan di berbagai daerah, dengan tetap menghargai keberagaman karakter dan kreativitas lokal.</p>';
    }
}