<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.home', [
            'pejabat'        => $this->getPejabatData(),
            'wisata'         => $this->getWisataData(),
            'berita'         => $this->getBeritaData(),
            'pelayanan'      => $this->getPelayananData(),
            'events'         => $this->getEventData(),
            'pengumuman'     => $this->getPengumumanData(),
            'agendaMingguIni'=> $this->getAgendaMingguIni(),
            'statistik'      => $this->getStatistikData(),
        ]);
    }

    /**
     * Data Pejabat - DINAMIS (bisa diambil dari DB atau CMS)
     * Saat ini menggunakan data statis sebagai seed, 
     * namun mudah diubah ke query Eloquent
     */
    private function getPejabatData(): array
    {
        // TODO: Ganti dengan query: return Pejabat::aktif()->get()->toArray();
        return [
            [
                'jabatan'   => 'Bupati Purbalingga',
                'nama'      => 'Dyah Hayuning Pratiwi',
                'periode'   => '2021 – 2026',
                'foto'      => null, // URL foto dari storage atau CDN
                'deskripsi' => 'Bupati Purbalingga periode 2021-2026, berkomitmen untuk mewujudkan Purbalingga yang semakin sejahtera, berkeadilan dan berdikari.',
            ],
            [
                'jabatan'   => 'Wakil Bupati Purbalingga',
                'nama'      => 'Sudono',
                'periode'   => '2021 – 2026',
                'foto'      => null,
                'deskripsi' => 'Wakil Bupati Purbalingga periode 2021-2026, mendukung program pembangunan daerah yang berkelanjutan dan inklusif.',
            ],
        ];
    }

    /**
     * Data Wisata
     */
    private function getWisataData(): array
    {
        return [
            [
                'nama'            => 'Owabong Water Park',
                'slug'            => 'owabong-water-park',
                'kategori'        => 'Wisata Air',
                'gambar'          => 'https://images.unsplash.com/photo-1575483434869-ba0f14ac5b68?w=600&q=80',
                'lokasi'          => 'Kec. Bojongsari, Purbalingga',
                'kecamatan'       => 'Bojongsari',
                'deskripsi'       => 'Objek wisata air terpopuler di Purbalingga dengan berbagai wahana seru dan kolam renang modern yang menjadi favorit keluarga.',
                'deskripsi_panjang' => 'Owabong (Obyek Wisata Air Bojongsari) adalah taman air terbesar dan terpopuler di Kabupaten Purbalingga. Dengan luas area lebih dari 5 hektar, Owabong menawarkan berbagai wahana air yang seru dan aman untuk seluruh keluarga. Terdapat kolam ombak, seluncuran, kolam renang anak, dan berbagai fasilitas rekreasi modern.',
                'harga_min'       => 35000,
                'harga_dewasa'    => 50000,
                'harga_anak'      => 35000,
                'rating'          => 4.5,
                'ulasan'          => 2847,
                'jam_buka'        => '08:00 – 17:00 WIB',
                'fasilitas'       => 'Parkir, Mushola, Food Court',
                'kontak'          => '(0281) 892234',
            ],
            [
                'nama'            => 'Gua Lawa',
                'slug'            => 'gua-lawa',
                'kategori'        => 'Wisata Alam',
                'gambar'          => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=600&q=80',
                'lokasi'          => 'Kec. Karangreja, Purbalingga',
                'kecamatan'       => 'Karangreja',
                'deskripsi'       => 'Gua alami yang menakjubkan dengan stalaktit dan stalagmit indah, serta ribuan kelelawar yang menjadi daya tarik utama wisata alam Purbalingga.',
                'deskripsi_panjang' => 'Gua Lawa merupakan gua alam yang berada di kaki Gunung Slamet. Gua ini memiliki panjang sekitar 1,5 km dengan kedalaman yang bervariasi. Di dalam gua terdapat stalaktit dan stalagmit yang terbentuk selama ribuan tahun, serta populasi kelelawar yang bisa mencapai jutaan ekor. Nama "Lawa" berasal dari bahasa Jawa yang berarti kelelawar.',
                'harga_min'       => 10000,
                'harga_dewasa'    => 15000,
                'harga_anak'      => 10000,
                'rating'          => 4.3,
                'ulasan'          => 1205,
                'jam_buka'        => '08:00 – 16:00 WIB',
                'fasilitas'       => 'Parkir, Guide Lokal, Warung',
                'kontak'          => '(0281) 894560',
            ],
            [
                'nama'            => 'Bukit Pertapaan',
                'slug'            => 'bukit-pertapaan',
                'kategori'        => 'Wisata Budaya',
                'gambar'          => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=600&q=80',
                'lokasi'          => 'Kec. Mrebet, Purbalingga',
                'kecamatan'       => 'Mrebet',
                'deskripsi'       => 'Destinasi wisata alam dan budaya dengan pemandangan kota Purbalingga dari ketinggian, dilengkapi situs sejarah dan area meditasi.',
                'deskripsi_panjang' => 'Bukit Pertapaan adalah destinasi wisata alam yang berada di ketinggian dengan pemandangan Kabupaten Purbalingga yang memukau. Selain keindahan alam, tempat ini juga memiliki nilai historis dan spiritual yang tinggi dengan adanya situs-situs pertapaan kuno.',
                'harga_min'       => 5000,
                'harga_dewasa'    => 10000,
                'harga_anak'      => 5000,
                'rating'          => 4.2,
                'ulasan'          => 876,
                'jam_buka'        => '07:00 – 17:00 WIB',
                'fasilitas'       => 'Parkir, Shelter, Warung',
                'kontak'          => '-',
            ],
            [
                'nama'            => 'Puncak Batur Agung',
                'slug'            => 'puncak-batur-agung',
                'kategori'        => 'Wisata Alam',
                'gambar'          => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=600&q=80',
                'lokasi'          => 'Kec. Karangreja, Purbalingga',
                'kecamatan'       => 'Karangreja',
                'deskripsi'       => 'Puncak pegunungan dengan panorama alam spektakuler, menjadi destinasi favorit para pendaki dan pecinta alam Jawa Tengah.',
                'deskripsi_panjang' => 'Puncak Batur Agung menawarkan pengalaman trekking yang menantang dengan hadiah pemandangan alam yang luar biasa di puncaknya. Dikelilingi hutan tropis yang masih asri dan udara sejuk khas pegunungan Slamet.',
                'harga_min'       => 15000,
                'harga_dewasa'    => 20000,
                'harga_anak'      => 15000,
                'rating'          => 4.6,
                'ulasan'          => 534,
                'jam_buka'        => '06:00 – 18:00 WIB',
                'fasilitas'       => 'Parkir, Rest Area, Pemandu',
                'kontak'          => '0812-3456-7890',
            ],
            [
                'nama'            => 'Kampung Wisata Serang',
                'slug'            => 'kampung-wisata-serang',
                'kategori'        => 'Wisata Budaya',
                'gambar'          => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&q=80',
                'lokasi'          => 'Desa Serang, Purbalingga',
                'kecamatan'       => 'Karangreja',
                'deskripsi'       => 'Kampung wisata berbasis budaya lokal dengan pengalaman membuat kerajinan, melihat proses industri bulu mata, dan mencicipi kuliner khas Banyumasan.',
                'deskripsi_panjang' => 'Kampung Wisata Serang adalah destinasi agrowisata dan budaya yang memperkenalkan kekayaan lokal Purbalingga. Pengunjung dapat menyaksikan langsung proses produksi bulu mata palsu yang terkenal, belajar membuat kerajinan tangan, dan menikmati sajian kuliner autentik Banyumasan.',
                'harga_min'       => 25000,
                'harga_dewasa'    => 35000,
                'harga_anak'      => 25000,
                'rating'          => 4.4,
                'ulasan'          => 412,
                'jam_buka'        => '09:00 – 16:00 WIB',
                'fasilitas'       => 'Parkir, Restoran, Souvenir',
                'kontak'          => '0813-2345-6789',
            ],
            [
                'nama'            => 'Air Terjun Curug Orog',
                'slug'            => 'curug-orog',
                'kategori'        => 'Wisata Alam',
                'gambar'          => 'https://images.unsplash.com/photo-1432405972618-c60b0225b8f9?w=600&q=80',
                'lokasi'          => 'Kec. Pengadegan, Purbalingga',
                'kecamatan'       => 'Pengadegan',
                'deskripsi'       => 'Air terjun alami yang tersembunyi di tengah hutan hijau, menjadi surga tersembunyi bagi pencinta wisata alam yang ingin merasakan kesegaran alam Purbalingga.',
                'deskripsi_panjang' => 'Curug Orog adalah air terjun cantik yang tersembunyi di dalam hutan lebat Kecamatan Pengadegan. Dengan ketinggian sekitar 25 meter, air terjun ini menawarkan pemandangan yang menakjubkan dan udara yang sejuk menyegarkan.',
                'harga_min'       => 5000,
                'harga_dewasa'    => 10000,
                'harga_anak'      => 5000,
                'rating'          => 4.1,
                'ulasan'          => 298,
                'jam_buka'        => '07:00 – 17:00 WIB',
                'fasilitas'       => 'Parkir, Warung, Area Selfie',
                'kontak'          => '-',
            ],
        ];
    }

    /**
     * Data Berita - DINAMIS (dari DB)
     * TODO: Ganti dengan Berita::latest()->take(5)->get()
     */
    private function getBeritaData(): array
    {
        return [
            [
                'judul'     => 'Pemkab Purbalingga Raih Penghargaan Smart City 2024 dari Kementerian Kominfo',
                'slug'      => 'pemkab-purbalingga-raih-penghargaan-smart-city-2024',
                'kategori'  => 'kecamatan',
                'gambar'    => 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=600&q=80',
                'ringkasan' => 'Kabupaten Purbalingga berhasil meraih penghargaan bergengsi Smart City 2024 dari Kementerian Komunikasi dan Informatika RI atas inovasi digitalisasi pelayanan publik yang dinilai outstanding.',
                'penulis'   => 'Humas Pemkab',
                'tanggal'   => '10 Mar 2025',
                'views'     => '3.2K',
            ],
            [
                'judul'     => 'Festival Kuliner Banyumasan Digelar di Alun-alun Purbalingga Meriahkan Akhir Pekan',
                'slug'      => 'festival-kuliner-banyumasan',
                'kategori'  => 'kecamatan',
                'gambar'    => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=600&q=80',
                'ringkasan' => 'Festival Kuliner Banyumasan tahunan kembali hadir memeriahkan Kota Purbalingga dengan ratusan stand kuliner dari 18 kecamatan.',
                'penulis'   => 'Dinas Pariwisata',
                'tanggal'   => '8 Mar 2025',
                'views'     => '1.8K',
            ],
            [
                'judul'     => 'Desa Serang Raih Juara 1 Lomba Desa Wisata Tingkat Provinsi Jawa Tengah',
                'slug'      => 'desa-serang-juara-desa-wisata',
                'kategori'  => 'desa',
                'gambar'    => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=600&q=80',
                'ringkasan' => 'Desa Serang, Kecamatan Karangreja berhasil meraih Juara 1 Lomba Desa Wisata Tingkat Provinsi Jawa Tengah 2024.',
                'penulis'   => 'Dispermasdes',
                'tanggal'   => '5 Mar 2025',
                'views'     => '945',
            ],
            [
                'judul'     => 'Pembangunan Infrastruktur Jalan Kecamatan Kemangkon Capai 95% Tahap Pertama',
                'slug'      => 'infrastruktur-kemangkon',
                'kategori'  => 'kecamatan',
                'gambar'    => 'https://images.unsplash.com/photo-1515162305285-0293e4767cc2?w=600&q=80',
                'ringkasan' => 'Proyek perbaikan jalan di Kecamatan Kemangkon sepanjang 12 km telah mencapai progres 95% pada tahap pertama.',
                'penulis'   => 'Dinas PUPR',
                'tanggal'   => '3 Mar 2025',
                'views'     => '712',
            ],
            [
                'judul'     => 'BUMDes Desa Karangjambe Ekspor Produk Olahan Kelapa ke Timur Tengah',
                'slug'      => 'bumdes-karangjambe-ekspor',
                'kategori'  => 'desa',
                'gambar'    => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=600&q=80',
                'ringkasan' => 'BUMDes Desa Karangjambe berhasil menembus pasar ekspor ke negara-negara Timur Tengah dengan produk olahan kelapa organik.',
                'penulis'   => 'Dispermasdes',
                'tanggal'   => '1 Mar 2025',
                'views'     => '634',
            ],
        ];
    }

    /**
     * Data Pelayanan Publik Digital
     */
    private function getPelayananData(): array
    {
        return [
            ['nama' => 'LPSE',           'deskripsi' => 'Layanan Pengadaan Secara Elektronik',           'icon' => 'fas fa-file-contract',     'url' => 'https://lpse.purbalinggakab.go.id',    'external' => true],
            ['nama' => 'Open Data',      'deskripsi' => 'Portal Data Terbuka Purbalingga',               'icon' => 'fas fa-database',          'url' => 'https://data.purbalinggakab.go.id',    'external' => true],
            ['nama' => 'PPID',           'deskripsi' => 'Pejabat Pengelola Informasi & Dokumentasi',     'icon' => 'fas fa-folder-open',       'url' => 'https://ppid.purbalinggakab.go.id',    'external' => true],
            ['nama' => 'Lapor Mas Bupati','deskripsi' => 'Kanal Pengaduan & Aspirasi Masyarakat',        'icon' => 'fas fa-comments',          'url' => 'https://lapor.go.id',                  'external' => true],
            ['nama' => 'JDIH',           'deskripsi' => 'Jaringan Dokumentasi & Informasi Hukum',        'icon' => 'fas fa-balance-scale',     'url' => 'https://jdih.purbalinggakab.go.id',    'external' => true],
            ['nama' => 'SIPD RI',        'deskripsi' => 'Sistem Informasi Pemerintah Daerah',            'icon' => 'fas fa-landmark',          'url' => 'https://sipd.kemendagri.go.id',        'external' => true],
            ['nama' => 'SiCantik',       'deskripsi' => 'Sistem Cerdas Perizinan Terintegrasi',          'icon' => 'fas fa-id-card',           'url' => '#',                                    'external' => false],
            ['nama' => 'OSS Indonesia',  'deskripsi' => 'Online Single Submission Perizinan Usaha',      'icon' => 'fas fa-briefcase',         'url' => 'https://oss.go.id',                    'external' => true],
            ['nama' => 'SIMHP',          'deskripsi' => 'Sistem Informasi Manajemen Hasil Pengawasan',   'icon' => 'fas fa-search',            'url' => '#',                                    'external' => false],
            ['nama' => 'RTH Purbalingga','deskripsi' => 'Ruang Terbuka Hijau Kota Purbalingga',          'icon' => 'fas fa-tree',              'url' => '#',                                    'external' => false],
            ['nama' => 'Radio LPPL',     'deskripsi' => 'Radio Publik Lokal Purbalingga',                'icon' => 'fas fa-radio',             'url' => '#',                                    'external' => false],
            ['nama' => 'Bang Toha',      'deskripsi' => 'Pelayanan Administrasi Online',                 'icon' => 'fas fa-user-circle',       'url' => '#',                                    'external' => false],
            ['nama' => 'Survey',         'deskripsi' => 'Survei Kepuasan Masyarakat',                    'icon' => 'fas fa-poll',              'url' => '#',                                    'external' => false],
            ['nama' => 'SAKIP',          'deskripsi' => 'Sistem Akuntabilitas Kinerja Pemerintah',       'icon' => 'fas fa-chart-line',        'url' => '#',                                    'external' => false],
            ['nama' => 'Si-INTAN',       'deskripsi' => 'Sistem Informasi Pengaduan Online',             'icon' => 'fas fa-headset',           'url' => '#',                                    'external' => false],
            ['nama' => 'SIRUP',          'deskripsi' => 'Sistem Informasi Rencana Umum Pengadaan',       'icon' => 'fas fa-shopping-basket',   'url' => 'https://sirup.lkpp.go.id',             'external' => true],
        ];
    }

    /**
     * Data Event / Agenda Kota
     */
    private function getEventData(): array
    {
        return [
            [
                'nama'          => 'Festival Daerah Purbalingga 2025',
                'kategori'      => 'Festival Daerah',
                'gambar'        => 'https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?w=600&q=80',
                'hari'          => '15',
                'bulan'         => 'Apr',
                'waktu'         => '09:00 - 22:00 WIB',
                'lokasi'        => 'Alun-alun Purbalingga',
                'penyelenggara' => 'Dinas Pariwisata & Kebudayaan',
            ],
            [
                'nama'          => 'Pagelaran Seni Wayang Kulit Semalam Suntuk',
                'kategori'      => 'Acara Budaya',
                'gambar'        => 'https://images.unsplash.com/photo-1605810230434-7631ac76ec81?w=600&q=80',
                'hari'          => '22',
                'bulan'         => 'Apr',
                'waktu'         => '19:00 - 05:00 WIB',
                'lokasi'        => 'Pendopo Dipokusumo',
                'penyelenggara' => 'Dinas Kebudayaan Purbalingga',
            ],
            [
                'nama'          => 'Purbalingga Trail Run 2025',
                'kategori'      => 'Event Wisata',
                'gambar'        => 'https://images.unsplash.com/photo-1551524559-8af4e6624178?w=600&q=80',
                'hari'          => '3',
                'bulan'         => 'Mei',
                'waktu'         => '05:00 - 12:00 WIB',
                'lokasi'        => 'Start: Gunung Slamet',
                'penyelenggara' => 'Dispora Purbalingga',
            ],
            [
                'nama'          => 'Musrenbang RKPD 2026 Kabupaten Purbalingga',
                'kategori'      => 'Kegiatan Pemerintah',
                'gambar'        => 'https://images.unsplash.com/photo-1560439513-74b037a25d84?w=600&q=80',
                'hari'          => '10',
                'bulan'         => 'Mei',
                'waktu'         => '08:00 - 16:00 WIB',
                'lokasi'        => 'Gedung Setda Purbalingga',
                'penyelenggara' => 'Bappeda Purbalingga',
            ],
        ];
    }

    /**
     * Data Pengumuman Penting - DINAMIS
     * TODO: Ganti dengan Pengumuman::aktif()->orderBy('prioritas')->take(6)->get()
     */
    private function getPengumumanData(): array
    {
        return [
            [
                'judul'     => 'Jadwal Seleksi CPNS Kabupaten Purbalingga Tahun 2025',
                'ringkasan' => 'Pemerintah Kabupaten Purbalingga membuka seleksi CPNS 2025 untuk 312 formasi pada berbagai bidang. Pendaftaran dibuka 1-15 April 2025.',
                'tanggal'   => '10 Mar 2025',
                'instansi'  => 'BKPSDM Purbalingga',
                'prioritas' => 'high',
            ],
            [
                'judul'     => 'Pemeliharaan Sistem SIPD RI: Layanan Akan Terganggu 12-13 Maret 2025',
                'ringkasan' => 'Pelaksanaan maintenance sistem SIPD RI akan dilaksanakan pada 12-13 Maret 2025, Pkl 00.00 – 06.00 WIB. Harap maklum atas ketidaknyamanan ini.',
                'tanggal'   => '9 Mar 2025',
                'instansi'  => 'Diskominfo Purbalingga',
                'prioritas' => 'medium',
            ],
            [
                'judul'     => 'Perubahan Tarif Retribusi Parkir Wilayah Purbalingga Mulai 1 April 2025',
                'ringkasan' => 'Sesuai Perda No.3 Tahun 2025, tarif retribusi parkir di wilayah Kabupaten Purbalingga akan mengalami penyesuaian mulai 1 April 2025.',
                'tanggal'   => '7 Mar 2025',
                'instansi'  => 'Dishub Purbalingga',
                'prioritas' => 'medium',
            ],
            [
                'judul'     => 'Penerimaan Siswa Baru (PPDB) SMP Negeri Tahun Ajaran 2025/2026',
                'ringkasan' => 'PPDB Online SMP Negeri se-Kabupaten Purbalingga tahun ajaran 2025/2026 dibuka mulai 20 Juni 2025. Pendaftaran dilakukan secara daring melalui ppdb.purbalinggakab.go.id.',
                'tanggal'   => '5 Mar 2025',
                'instansi'  => 'Dinas Pendidikan',
                'prioritas' => 'low',
            ],
            [
                'judul'     => 'Pembayaran PBB-P2 Tahun 2025: Dapatkan Diskon 10% Bayar Sebelum Juni',
                'ringkasan' => 'Bagi wajib pajak yang melunasi PBB-P2 sebelum 30 Juni 2025 akan mendapat diskon 10%. Pembayaran bisa dilakukan di Bank Jateng, BRI, Kantor Pos, atau melalui aplikasi.',
                'tanggal'   => '3 Mar 2025',
                'instansi'  => 'BPKPAD Purbalingga',
                'prioritas' => 'low',
            ],
        ];
    }

    /**
     * Agenda Minggu Ini untuk Sidebar Pengumuman
     */
    private function getAgendaMingguIni(): array
    {
        return [
            ['hari_ke' => '10', 'bln_singkat' => 'Mar', 'kegiatan' => 'Rapat Koordinasi Pembangunan Daerah', 'waktu' => '09:00 WIB'],
            ['hari_ke' => '12', 'bln_singkat' => 'Mar', 'kegiatan' => 'Sosialisasi Program JKN Masyarakat', 'waktu' => '13:00 WIB'],
            ['hari_ke' => '14', 'bln_singkat' => 'Mar', 'kegiatan' => 'Pasar Rakyat Ramadan Purbalingga', 'waktu' => '08:00 WIB'],
            ['hari_ke' => '15', 'bln_singkat' => 'Mar', 'kegiatan' => 'Festival UMKM & Kuliner Nusantara', 'waktu' => '10:00 WIB'],
        ];
    }

    /**
     * Data Statistik Kota - DINAMIS
     * TODO: Sinkronisasi dengan API BPS atau database lokal
     */
    private function getStatistikData(): array
    {
        return [
            'ringkasan' => [
                ['label' => 'Jumlah Penduduk',       'nilai' => '920',  'satuan' => 'rb',  'icon' => 'fas fa-users'],
                ['label' => 'Kepadatan Penduduk',    'nilai' => '1.183','satuan' => '/km²', 'icon' => 'fas fa-map'],
                ['label' => 'Jumlah Kecamatan',      'nilai' => '18',   'satuan' => '',    'icon' => 'fas fa-th-large'],
                ['label' => 'Jumlah Desa/Kelurahan', 'nilai' => '239',  'satuan' => '',    'icon' => 'fas fa-home'],
                ['label' => 'Luas Wilayah',           'nilai' => '777',  'satuan' => 'km²', 'icon' => 'fas fa-ruler-combined'],
                ['label' => 'IPM Purbalingga',        'nilai' => '69.8', 'satuan' => '',    'icon' => 'fas fa-chart-line'],
                ['label' => 'PDRB Per Kapita',        'nilai' => '22',   'satuan' => 'jt',  'icon' => 'fas fa-coins'],
                ['label' => 'Angkatan Kerja',         'nilai' => '478',  'satuan' => 'rb',  'icon' => 'fas fa-briefcase'],
            ],
            'pendidikan' => [
                ['level' => 'Tidak / Belum Sekolah',  'persen' => 12,  'warna' => '#94a3b8'],
                ['level' => 'SD / Sederajat',         'persen' => 38,  'warna' => '#64748b'],
                ['level' => 'SMP / Sederajat',        'persen' => 22,  'warna' => '#0d9488'],
                ['level' => 'SMA / SMK / Sederajat',  'persen' => 20,  'warna' => '#0f766e'],
                ['level' => 'Diploma / Sarjana',      'persen' => 8,   'warna' => '#2dd4bf'],
            ],
            'ekonomi' => [
                ['sektor' => 'Industri Pengolahan',   'kontribusi' => 42, 'warna' => '#0d9488'],
                ['sektor' => 'Pertanian & Kehutanan', 'kontribusi' => 28, 'warna' => '#16a34a'],
                ['sektor' => 'Perdagangan',           'kontribusi' => 16, 'warna' => '#2dd4bf'],
                ['sektor' => 'Pariwisata & Jasa',     'kontribusi' => 9,  'warna' => '#d4a853'],
                ['sektor' => 'Lainnya',               'kontribusi' => 5,  'warna' => '#94a3b8'],
            ],
        ];
    }

    /**
     * Search Handler
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $kategori = $request->get('kategori', 'semua');

        // TODO: Implementasi search ke database
        return response()->json([
            'query'    => $query,
            'kategori' => $kategori,
            'results'  => [],
            'total'    => 0,
        ]);
    }
}
