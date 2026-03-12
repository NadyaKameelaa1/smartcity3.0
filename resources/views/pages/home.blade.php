@extends('layouts.app')

@section('title', 'Portal Informasi Kabupaten Purbalingga')

@section('content')

<!-- SEARCH BAR SECTION - DIPINDAH KE ATAS HERO -->
<!-- <section class="search-section" style="padding-top: 100px; margin-top: 70px;">
    <div class="container">
        <div class="search-wrapper fade-in-up">
            <div class="search-header">
                <i class="fas fa-search search-icon"></i>
                <h2 class="search-title">CARI INFORMASI PURBALINGGA</h2>
            </div>
            
            <div class="search-box-container">
                <div class="search-box">
                    <input type="text" class="search-input" placeholder="Ketik kata kunci pencarian..." id="mainSearchInput">
                    <button class="search-btn" id="mainSearchBtn">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                
                <div class="search-categories">
                    <span class="search-cat active" data-cat="semua">Semua</span>
                    <span class="search-cat" data-cat="wisata">Wisata</span>
                    <span class="search-cat" data-cat="berita">Berita</span>
                    <span class="search-cat" data-cat="event">Event</span>
                    <span class="search-cat" data-cat="pelayanan">Pelayanan</span>
                    <span class="search-cat" data-cat="pengumuman">Pengumuman</span>
                </div>
            </div>
        </div>
    </div>
</section> -->

<!-- HERO SECTION DENGAN VIDEO BACKGROUND -->
<section class="hero" id="home">
    <!-- Video Background -->
    <div class="hero-video-container">
        <video class="hero-video" autoplay muted loop playsinline>
            <source src="{{ asset('videos/Purbalingga.mp4') }}" type="video/mp4">
            <!-- Fallback jika video tidak bisa diputar -->
            <div class="hero-bg-fallback"></div>
        </video>
        <div class="hero-video-overlay"></div>
    </div>
    
    <div class="hero-gradient"></div>
    <div class="hero-pattern"></div>
    
    <div class="container" style="position:relative;z-index:2;width:100%;">
        <div class="hero-content" style="text-align: center; max-width: 900px; margin: 0 auto;">
            <!-- Badge -->
            <div class="hero-badge" style="display: inline-flex; margin-bottom: 20px;">
                <i class="fas fa-star"></i> Kabupaten Purbalingga — Jawa Tengah
            </div>
            
            <!-- Title -->
            <div style="margin-bottom: 40px;">
                <h1 class="hero-title" style="font-size: clamp(40px, 8vw, 80px); letter-spacing: 1px;">
                    Smart City
                </h1>
                <div class="title-sub-row" style="position: relative;">
                    <div class="title-line title-line-left"></div>
                    <span class="title-city">Purbalingga</span>
                    <div class="title-line title-line-right"></div>
                </div>
            </div>
            
            <div class="search-wrapper fade-in-up" style="max-width: 700px; margin: 0 auto 30px auto;">
                <div class="search-box-container" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); border-radius: 60px; padding: 5px;">
                    <div class="search-box" style="display: flex; align-items: center;">
                        <input type="text" class="search-input" placeholder="Ketik kata kunci pencarian..." id="mainSearchInput" 
                               style="flex: 1; background: transparent; border: none; padding: 15px 25px; font-size: 16px; outline: none;">
                        <button class="search-btn" id="mainSearchBtn" 
                                style="background: var(--teal-600); border: none; border-radius: 50px; padding: 12px 30px; color: white; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; margin-right: 5px;">
                            <i class="fas fa-search"></i> Cari
                        </button>
                    </div>
                </div>
                
                <div class="search-categories" style="display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; margin-top: 20px;">
                    <span class="search-cat active" data-cat="semua" style="backdrop-filter: blur(5px); padding: 8px 18px; border-radius: 50px; background: rgba(255,255,255,0.15); color: white; font-size: 13px; cursor: pointer; border: 1px solid rgba(255,255,255,0.2); transition: all 0.3s ease;">Semua</span>
                    <span class="search-cat" data-cat="wisata" style="backdrop-filter: blur(5px); padding: 8px 18px; border-radius: 50px; background: rgba(255,255,255,0.15); color: white; font-size: 13px; cursor: pointer; border: 1px solid rgba(255,255,255,0.2); transition: all 0.3s ease;">Wisata</span>
                    <span class="search-cat" data-cat="berita" style="backdrop-filter: blur(5px); padding: 8px 18px; border-radius: 50px; background: rgba(255,255,255,0.15); color: white; font-size: 13px; cursor: pointer; border: 1px solid rgba(255,255,255,0.2); transition: all 0.3s ease;">Berita</span>
                    <span class="search-cat" data-cat="event" style="backdrop-filter: blur(5px); padding: 8px 18px; border-radius: 50px; background: rgba(255,255,255,0.15); color: white; font-size: 13px; cursor: pointer; border: 1px solid rgba(255,255,255,0.2); transition: all 0.3s ease;">Event</span>
                    <span class="search-cat" data-cat="pelayanan" style="backdrop-filter: blur(5px); padding: 8px 18px; border-radius: 50px; background: rgba(255,255,255,0.15); color: white; font-size: 13px; cursor: pointer; border: 1px solid rgba(255,255,255,0.2); transition: all 0.3s ease;">Pelayanan</span>
                    <span class="search-cat" data-cat="pengumuman" style="backdrop-filter: blur(5px); padding: 8px 18px; border-radius: 50px; background: rgba(255,255,255,0.15); color: white; font-size: 13px; cursor: pointer; border: 1px solid rgba(255,255,255,0.2); transition: all 0.3s ease;">Pengumuman</span>
                </div>
            </div>
            
            <!-- Hero Actions (Buttons) -->
            <div class="hero-actions" style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
                <a href="#profil" class="btn btn-primary" style="background: var(--teal-600); color: white; padding: 12px 28px; border-radius: 50px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-compass"></i> Jelajahi Purbalingga
                </a>
                <a href="#wisata" class="btn" style="background: rgba(255,255,255,.12); color: white; border: 1px solid rgba(255,255,255,.2); padding: 12px 28px; border-radius: 50px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-map-marked-alt"></i> Destinasi Wisata
                </a>
            </div>
        </div>
    </div>
</section>


<!-- HERO
<section class="hero" id="home">
    <div class="hero-bg"></div>
    <div class="hero-gradient"></div>
    <div class="hero-pattern"></div>
    <div class="container" style="position:relative;z-index:2;width:100%;">
        <div class="hero-content">
            <div class="hero-badge"><i class="fas fa-star"></i> Kabupaten Purbalingga — Jawa Tengah</div>
            <h1 class="hero-title">Selamat Datang di<span>Purbalingga</span></h1>
            <p class="hero-desc">Portal resmi informasi publik Kabupaten Purbalingga. Temukan informasi seputar pariwisata, pemerintahan, berita terkini, pelayanan publik, dan segala hal tentang kota yang berbudaya dan berkembang.</p>
            <div class="hero-actions">
                <a href="#profil" class="btn btn-primary"><i class="fas fa-compass"></i> Jelajahi Purbalingga</a>
                <a href="#wisata" class="btn" style="background:rgba(255,255,255,.12);color:white;border:1px solid rgba(255,255,255,.2);"><i class="fas fa-map-marked-alt"></i> Destinasi Wisata</a>
            </div>
        </div>
        <div class="hero-stats">
            <div class="hero-stat"><div class="hero-stat-num">18</div><div class="hero-stat-label">Kecamatan</div></div>
            <div class="hero-stat"><div class="hero-stat-num">239</div><div class="hero-stat-label">Desa/Kelurahan</div></div>
            <div class="hero-stat"><div class="hero-stat-num">977<span style="font-size:18px;">km²</span></div><div class="hero-stat-label">Luas Wilayah</div></div>
            <div class="hero-stat"><div class="hero-stat-num">920<span style="font-size:18px;">rb</span></div><div class="hero-stat-label">Penduduk</div></div>
        </div>
    </div>
</section> -->

<!-- PROFIL KOTA -->
<section class="profil-section section" id="profil">
    <div class="container">
        <div class="section-header fade-in-up">
            <div class="section-label"><i class="fas fa-city"></i> Profil Kota</div>
            <h2 class="section-title">Mengenal Kabupaten Purbalingga</h2>
            <p class="section-desc">Informasi lengkap tentang Kabupaten Purbalingga, mulai dari sejarah, visi misi, hingga profil pejabat daerah.</p>
        </div>
        <div class="profil-tabs fade-in-up">
            <button class="profil-tab active" data-tab="tentang"><i class="fas fa-info-circle"></i> Tentang Purbalingga</button>
            <button class="profil-tab" data-tab="sejarah"><i class="fas fa-scroll"></i> Sejarah</button>
            <button class="profil-tab" data-tab="visimisi"><i class="fas fa-bullseye"></i> Visi & Misi</button>
            <button class="profil-tab" data-tab="pejabat"><i class="fas fa-user-tie"></i> Profil Pejabat</button>
        </div>

        <!-- Tab Tentang - Dengan Hero Style -->
        <div class="profil-panel active" id="tab-tentang">
            <div class="tentang-hero-style fade-in-up">
                @php
                    $bgImage = asset('img/tentang/tentang-pbg.jpg');
                @endphp

                <div class="tentang-hero-bg" style="background-image: url('{{ $bgImage }}');"></div>
                <div class="tentang-hero-gradient"></div>
                <div class="tentang-hero-pattern"></div>
                
                <div class="tentang-content-wrapper">
                
                    <div class="tentang-left">
                        <div class="tentang-badge">
                            <i class="fas fa-info-circle"></i> Tentang Kabupaten Purbalingga
                        </div>
                        <h2>Kota Purbalingga</h2>
                        <p>Kabupaten Purbalingga adalah sebuah kabupaten di Provinsi Jawa Tengah, Indonesia. Kabupaten ini berbatasan dengan Kabupaten Banjarnegara di selatan dan timur, Kabupaten Pemalang di utara, Kabupaten Banyumas di barat.</p>
                        <p>Purbalingga dikenal dengan berbagai produk unggulan seperti bulu mata palsu, knalpot, dan rambut palsu yang dipasarkan ke mancanegara. Selain industri, Purbalingga juga memiliki potensi wisata alam yang kaya.</p>
                        <p>Kota ini berkembang pesat dengan berbagai infrastruktur modern, termasuk Bandara Jenderal Besar Soedirman, Bandar Udara pertama di Jawa Tengah bagian selatan.</p>
                    </div>
                    
                    <div class="tentang-right">
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
                            <div style="width: 40px; height: 40px; background: var(--teal-500); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-chart-pie"></i>
                            </div>
                            <h3 style="font-family: var(--font-display); font-size: 20px; color: white; margin: 0;">Fakta Singkat</h3>
                        </div>
                        
                        <div class="tentang-facts-grid">
                            <div class="tentang-fact-item">
                                <div class="tentang-fact-label"><i class="fas fa-map-marker-alt" style="margin-right: 5px;"></i> Ibu Kota</div>
                                <div class="tentang-fact-value">Kota Purbalingga</div>
                            </div>
                            <div class="tentang-fact-item">
                                <div class="tentang-fact-label"><i class="fas fa-ruler-combined"></i> Luas Wilayah</div>
                                <div class="tentang-fact-value">777,65 km²</div>
                            </div>
                            <div class="tentang-fact-item">
                                <div class="tentang-fact-label"><i class="fas fa-building"></i> Jumlah Kecamatan</div>
                                <div class="tentang-fact-value">18 Kecamatan</div>
                            </div>
                            <div class="tentang-fact-item">
                                <div class="tentang-fact-label"><i class="fas fa-flag"></i> Jumlah Desa/Kel.</div>
                                <div class="tentang-fact-value">239 Desa/Kelurahan</div>
                            </div>
                            <div class="tentang-fact-item">
                                <div class="tentang-fact-label"><i class="fas fa-mail-bulk"></i> Kode Pos</div>
                                <div class="tentang-fact-value">53300–53392</div>
                            </div>
                            <div class="tentang-fact-item">
                                <div class="tentang-fact-label"><i class="fas fa-language"></i> Bahasa</div>
                                <div class="tentang-fact-value">Banyumasan, Indonesia</div>
                            </div>
                        </div>
                        
                        <div class="tentang-description">
                            <i class="fas fa-quote-left" style="color: var(--teal-300); margin-right: 8px;"></i>
                            Purbalingga terus berkembang menjadi kota smart city dengan tetap mempertahankan kearifan lokal dan budaya Banyumasan.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Tentang -->
        <!-- <div class="profil-panel active" id="tab-tentang">
            <div class="profil-tentang-grid">
                <div class="profil-image-wrap fade-in-up">
                    <img src="{{ asset('img/tentang/tentang-pbg.jpg') }}" alt="Purbalingga">
                    <div class="profil-image-badge"><i class="fas fa-map-marker-alt"></i> Kabupaten Purbalingga</div>
                </div>
                <div class="profil-text fade-in-up">
                    <h2>Tentang Purbalingga</h2>
                    <p>Kabupaten Purbalingga adalah sebuah kabupaten di Provinsi Jawa Tengah, Indonesia. Kabupaten ini berbatasan dengan Kabupaten Banjarnegara di selatan dan timur, Kabupaten Pemalang di utara, Kabupaten Banyumas di barat.</p>
                    <p>Purbalingga dikenal dengan berbagai produk unggulan seperti bulu mata palsu, knalpot, dan rambut palsu yang dipasarkan ke mancanegara. Selain industri, Purbalingga juga memiliki potensi wisata alam yang kaya.</p>
                    <p>Kota ini berkembang pesat dengan berbagai infrastruktur modern, termasuk Bandara Jenderal Besar Soedirman, Bandar Udara pertama di Jawa Tengah bagian selatan.</p>
                    <div class="profil-facts">
                        <div class="profil-fact"><div class="profil-fact-label">Ibu Kota</div><div class="profil-fact-value">Kota Purbalingga</div></div>
                        <div class="profil-fact"><div class="profil-fact-label">Luas Wilayah</div><div class="profil-fact-value">777,65 km²</div></div>
                        <div class="profil-fact"><div class="profil-fact-label">Jumlah Kecamatan</div><div class="profil-fact-value">18 Kecamatan</div></div>
                        <div class="profil-fact"><div class="profil-fact-label">Jumlah Desa/Kel.</div><div class="profil-fact-value">239 Desa/Kelurahan</div></div>
                        <div class="profil-fact"><div class="profil-fact-label">Kode Pos</div><div class="profil-fact-value">53300–53392</div></div>
                        <div class="profil-fact"><div class="profil-fact-label">Bahasa</div><div class="profil-fact-value">Banyumasan, Indonesia</div></div>
                    </div>
                </div>
            </div>
        </div> -->

        <!-- Tab Sejarah
        <div class="profil-panel" id="tab-sejarah">
            <div class="sejarah-timeline">
                <div class="timeline-item">
                    <div class="timeline-content"><div class="timeline-year">1724</div><div class="timeline-title">Awal Berdirinya Purbalingga</div><div class="timeline-desc">Purbalingga pertama kali disebutkan dalam sejarah sebagai wilayah administratif pada masa Kerajaan Mataram Islam.</div></div>
                    <div class="timeline-dot"><div class="timeline-dot-inner"></div></div>
                    <div class="timeline-spacer"></div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-spacer"></div>
                    <div class="timeline-dot"><div class="timeline-dot-inner"></div></div>
                    <div class="timeline-content"><div class="timeline-year">1831</div><div class="timeline-title">Era Kolonial Belanda</div><div class="timeline-desc">Di bawah pemerintahan Belanda, Purbalingga ditetapkan sebagai kabupaten resmi dengan sistem pemerintahan yang terstruktur.</div></div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-content"><div class="timeline-year">1945</div><div class="timeline-title">Kemerdekaan Indonesia</div><div class="timeline-desc">Pasca proklamasi kemerdekaan, Purbalingga menjadi bagian dari Republik Indonesia dan terus berkembang di Karesidenan Banyumas.</div></div>
                    <div class="timeline-dot"><div class="timeline-dot-inner"></div></div>
                    <div class="timeline-spacer"></div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-spacer"></div>
                    <div class="timeline-dot"><div class="timeline-dot-inner"></div></div>
                    <div class="timeline-content"><div class="timeline-year">1980an</div><div class="timeline-title">Perkembangan Industri</div><div class="timeline-desc">Industri bulu mata palsu, knalpot, dan rambut palsu mulai berkembang pesat, menjadikan Purbalingga dikenal sebagai penghasil produk ekspor.</div></div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-content"><div class="timeline-year">2016</div><div class="timeline-title">Bandara Jend. Besar Soedirman</div><div class="timeline-desc">Peresmian bandara membuka konektivitas udara pertama untuk wilayah Jawa Tengah bagian selatan.</div></div>
                    <div class="timeline-dot"><div class="timeline-dot-inner"></div></div>
                    <div class="timeline-spacer"></div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-spacer"></div>
                    <div class="timeline-dot"><div class="timeline-dot-inner"></div></div>
                    <div class="timeline-content"><div class="timeline-year">Kini</div><div class="timeline-title">Kota Smart & Berbudaya</div><div class="timeline-desc">Purbalingga terus bertransformasi menjadi kota modern berbasis smart city, dengan tetap menjaga nilai-nilai budaya lokal Banyumasan.</div></div>
                </div>
            </div>
        </div> -->

        <!-- Tab Sejarah -->
<div class="profil-panel" id="tab-sejarah">
    <!-- Timeline Sejarah -->
    <div class="sejarah-timeline">
        <div class="timeline-item">
            <div class="timeline-content">
                <div class="timeline-year">1740-1760</div>
                <div class="timeline-title">Masa Kyai Arsantaka</div>
                <div class="timeline-desc">Kyai Arsantaka (putra Bupati Onje II) menjadi Demang di Kademangan Pagendolan, wilayah di bawah Karanglewas yang dipimpin Tumenggung Dipayuda I. Berjasa dalam Perang Jenar (bagian dari Perang Mangkubumen).</div>
            </div>
            <div class="timeline-dot"><div class="timeline-dot-inner"></div></div>
            <div class="timeline-spacer"></div>
        </div>
        
        <div class="timeline-item">
            <div class="timeline-spacer"></div>
            <div class="timeline-dot"><div class="timeline-dot-inner"></div></div>
            <div class="timeline-content">
                <div class="timeline-year">Akhir Abad 18</div>
                <div class="timeline-title">Kyai Arsayuda Menjadi Tumenggung</div>
                <div class="timeline-desc">Atas jasa Kyai Arsantaka, putranya Kyai Arsayuda diangkat menjadi menantu Adipati Banyumas R. Tumenggung Yudanegara dan kemudian menjadi Tumenggung Karanglewas bergelar Raden Tumenggung Dipayuda III.</div>
            </div>
        </div>
        
        <div class="timeline-item">
            <div class="timeline-content">
                <div class="timeline-year">18 Desember 1830</div>
                <div class="timeline-title">Hari Jadi Kabupaten Purbalingga</div>
                <div class="timeline-desc">Pusat pemerintahan dipindah dari Karanglewas ke Desa Purbalingga. Raden Tumenggung Dipayuda III menjadi Bupati pertama. Ditetapkan melalui Perda No. 15 Tahun 1996 sebagai hari jadi Kabupaten Purbalingga (3 Rajab 1246 H / 3 Rajab 1758 Je).</div>
            </div>
            <div class="timeline-dot"><div class="timeline-dot-inner"></div></div>
            <div class="timeline-spacer"></div>
        </div>
        
        <div class="timeline-item">
            <div class="timeline-spacer"></div>
            <div class="timeline-dot"><div class="timeline-dot-inner"></div></div>
            <div class="timeline-content">
                <div class="timeline-year">1831</div>
                <div class="timeline-title">Era Kolonial Belanda</div>
                <div class="timeline-desc">Di bawah pemerintahan Belanda, Purbalingga ditetapkan sebagai kabupaten resmi dengan sistem pemerintahan yang terstruktur.</div>
            </div>
        </div>
        
        <div class="timeline-item">
            <div class="timeline-content">
                <div class="timeline-year">1945</div>
                <div class="timeline-title">Kemerdekaan Indonesia</div>
                <div class="timeline-desc">Pasca proklamasi kemerdekaan, Purbalingga menjadi bagian dari Republik Indonesia dan terus berkembang di Karesidenan Banyumas.</div>
            </div>
            <div class="timeline-dot"><div class="timeline-dot-inner"></div></div>
            <div class="timeline-spacer"></div>
        </div>
        
        <div class="timeline-item">
            <div class="timeline-spacer"></div>
            <div class="timeline-dot"><div class="timeline-dot-inner"></div></div>
            <div class="timeline-content">
                <div class="timeline-year">1980-an</div>
                <div class="timeline-title">Perkembangan Industri</div>
                <div class="timeline-desc">Industri bulu mata palsu, knalpot, dan rambut palsu mulai berkembang pesat, menjadikan Purbalingga dikenal sebagai penghasil produk ekspor.</div>
            </div>
        </div>
        
        <div class="timeline-item">
            <div class="timeline-content">
                <div class="timeline-year">2016</div>
                <div class="timeline-title">Bandara Jend. Besar Soedirman</div>
                <div class="timeline-desc">Peresmian bandara membuka konektivitas udara pertama untuk wilayah Jawa Tengah bagian selatan.</div>
            </div>
            <div class="timeline-dot"><div class="timeline-dot-inner"></div></div>
            <div class="timeline-spacer"></div>
        </div>
        
        <div class="timeline-item">
            <div class="timeline-spacer"></div>
            <div class="timeline-dot"><div class="timeline-dot-inner"></div></div>
            <div class="timeline-content">
                <div class="timeline-year">Kini</div>
                <div class="timeline-title">Kota Smart & Berbudaya</div>
                <div class="timeline-desc">Purbalingga terus bertransformasi menjadi kota modern berbasis smart city, dengan tetap menjaga nilai-nilai budaya lokal Banyumasan.</div>
            </div>
        </div>
    </div>
    <!-- 
    
    <div style="margin-top: 60px;">
        <div class="section-header fade-in-up" style="margin-bottom: 30px;">
            <div class="section-label"><i class="fas fa-archway"></i> Peninggalan Sejarah</div>
            <h3 class="section-title" style="font-size: 28px;">Cagar Budaya & Peninggalan Purbakala</h3>
            <p class="section-desc">Berbagai peninggalan sejarah dan purbakala yang tersebar di wilayah Kabupaten Purbalingga.</p>
        </div>
        
        <div class="peninggalan-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 24px;">
            
            <div class="peninggalan-card" style="background: white; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-card); border: 1px solid var(--border);">
                <div style="height: 200px; background: linear-gradient(135deg, var(--teal-100), var(--teal-200)); display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-mountain" style="font-size: 64px; color: var(--teal-500);"></i>
                </div>
                <div style="padding: 24px;">
                    <h4 style="font-family: var(--font-display); font-size: 18px; margin-bottom: 8px; color: var(--dark);">Batu Lingga</h4>
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px; font-size: 13px; color: var(--teal-600);">
                        <i class="fas fa-map-marker-alt"></i> Desa Candinata, Kecamatan Kutasari
                    </div>
                    <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6;">Peninggalan nenek moyang berupa batu bercorak Hindu. Berjarak +8 km dari kota Purbalingga.</p>
                </div>
            </div>
            
         
            <div class="peninggalan-card" style="background: white; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-card); border: 1px solid var(--border);">
                <div style="height: 200px; background: linear-gradient(135deg, var(--teal-100), var(--teal-200)); display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-cave" style="font-size: 64px; color: var(--teal-500);"></i>
                </div>
                <div style="padding: 24px;">
                    <h4 style="font-family: var(--font-display); font-size: 18px; margin-bottom: 8px; color: var(--dark);">Gua Genteng & Batu Lingga</h4>
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px; font-size: 13px; color: var(--teal-600);">
                        <i class="fas fa-map-marker-alt"></i> Desa Candinata, Kecamatan Kutasari
                    </div>
                    <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6;">Gua di lereng bukit terbentuk dari lelehan lava membeku. Sering digunakan untuk semedi. Berjarak +8 km dari kota.</p>
                </div>
            </div>
            
          
            <div class="peninggalan-card" style="background: white; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-card); border: 1px solid var(--border);">
                <div style="height: 200px; background: linear-gradient(135deg, var(--teal-100), var(--teal-200)); display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-tombstone" style="font-size: 64px; color: var(--teal-500);"></i>
                </div>
                <div style="padding: 24px;">
                    <h4 style="font-family: var(--font-display); font-size: 18px; margin-bottom: 8px; color: var(--dark);">Giri Cendana</h4>
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px; font-size: 13px; color: var(--teal-600);">
                        <i class="fas fa-map-marker-alt"></i> Desa Kojongan, Kecamatan Bojongsari
                    </div>
                    <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6;">Makam para Bupati Purbalingga bergelar Adipati Dipokusumo (II, III, IV, V dan VI). Berjarak +5 km dari kota.</p>
                </div>
            </div>
            
            <div class="peninggalan-card" style="background: white; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-card); border: 1px solid var(--border);">
                <div style="height: 200px; background: linear-gradient(135deg, var(--teal-100), var(--teal-200)); display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-water" style="font-size: 64px; color: var(--teal-500);"></i>
                </div>
                <div style="padding: 24px;">
                    <h4 style="font-family: var(--font-display); font-size: 18px; margin-bottom: 8px; color: var(--dark);">Gombangan</h4>
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px; font-size: 13px; color: var(--teal-600);">
                        <i class="fas fa-map-marker-alt"></i> Dukuh Brubahan, Desa Kajongan, Bojongsari
                    </div>
                    <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6;">Tempat mandi sumber mata air. Dipercaya dapat memberikan tuah awet muda, mendapat jodoh, dan naik derajat. Ramai dikunjungi malam Jumat Kliwon.</p>
                </div>
            </div>
            
            <div class="peninggalan-card" style="background: white; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-card); border: 1px solid var(--border);">
                <div style="height: 200px; background: linear-gradient(135deg, var(--teal-100), var(--teal-200)); display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-faucet" style="font-size: 64px; color: var(--teal-500);"></i>
                </div>
                <div style="padding: 24px;">
                    <h4 style="font-family: var(--font-display); font-size: 18px; margin-bottom: 8px; color: var(--dark);">Sendang / Petirtaan</h4>
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px; font-size: 13px; color: var(--teal-600);">
                        <i class="fas fa-map-marker-alt"></i> Desa Semingkir, Kecamatan Kutasari
                    </div>
                    <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6;">Sendang yang dipercaya dapat memberikan tuah. Dikunjungi pada malam-malam tertentu. Berjarak +7 km dari kota.</p>
                </div>
            </div>
            
            <div class="peninggalan-card" style="background: white; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-card); border: 1px solid var(--border);">
                <div style="height: 200px; background: linear-gradient(135deg, var(--teal-100), var(--teal-200)); display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-pray" style="font-size: 64px; color: var(--teal-500);"></i>
                </div>
                <div style="padding: 24px;">
                    <h4 style="font-family: var(--font-display); font-size: 18px; margin-bottom: 8px; color: var(--dark);">Makam Kyai Wilah</h4>
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px; font-size: 13px; color: var(--teal-600);">
                        <i class="fas fa-map-marker-alt"></i> Desa Karangsari, Kecamatan Kalimanah
                    </div>
                    <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6;">Makam tokoh agama Islam berpengaruh. Sering dikunjungi untuk mendoakan dan mengharap berkah. Berjarak +5 km dari kota.</p>
                </div>
            </div>
            
            <div class="peninggalan-card" style="background: white; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-card); border: 1px solid var(--border);">
                <div style="height: 200px; background: linear-gradient(135deg, var(--teal-100), var(--teal-200)); display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-stone" style="font-size: 64px; color: var(--teal-500);"></i>
                </div>
                <div style="padding: 24px;">
                    <h4 style="font-family: var(--font-display); font-size: 18px; margin-bottom: 8px; color: var(--dark);">Batu Lingga, Yoni & Palus</h4>
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px; font-size: 13px; color: var(--teal-600);">
                        <i class="fas fa-map-marker-alt"></i> Desa Kedungbenda, Kecamatan Kemangkon
                    </div>
                    <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6;">Peninggalan pada masa Hindu. Berjarak +14 km dari kota Purbalingga.</p>
                </div>
            </div>
            
            <div class="peninggalan-card" style="background: white; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-card); border: 1px solid var(--border);">
                <div style="height: 200px; background: linear-gradient(135deg, var(--teal-100), var(--teal-200)); display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-tombstone-alt" style="font-size: 64px; color: var(--teal-500);"></i>
                </div>
                <div style="padding: 24px;">
                    <h4 style="font-family: var(--font-display); font-size: 18px; margin-bottom: 8px; color: var(--dark);">Makam Narasoma</h4>
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px; font-size: 13px; color: var(--teal-600);">
                        <i class="fas fa-map-marker-alt"></i> Kelurahan Purbalingga Lor, Kecamatan Purbalingga
                    </div>
                    <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6;">Makam bersejarah di pusat kota Purbalingga.</p>
                </div>
            </div>
            
            <div class="peninggalan-card" style="background: white; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-card); border: 1px solid var(--border);">
                <div style="height: 200px; background: linear-gradient(135deg, var(--teal-100), var(--teal-200)); display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-mountain" style="font-size: 64px; color: var(--teal-500);"></i>
                </div>
                <div style="padding: 24px;">
                    <h4 style="font-family: var(--font-display); font-size: 18px; margin-bottom: 8px; color: var(--dark);">Ardi Lawet</h4>
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px; font-size: 13px; color: var(--teal-600);">
                        <i class="fas fa-map-marker-alt"></i> Desa Panusupan, Kecamatan Rembang
                    </div>
                    <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6;">Objek wisata ziarah makam Syekh Jambu Karang (penyebar agama Islam). Terdapat kuku dan rambut keramat. Ramai dikunjungi Rabu Pon Bulan Suro. Berjarak +30 km dari kota.</p>
                    <div style="margin-top: 12px; padding-top: 12px; border-top: 1px dashed var(--border); font-size: 12px; color: var(--text-muted);">
                        <strong>Alternatif jalur:</strong>
                        <ul style="margin-top: 6px; list-style: none;">
                            <li><i class="fas fa-arrow-right" style="color: var(--teal-400); font-size: 10px;"></i> Purbalingga → Bobotsari → Karanganyar → Karangmoncol → Rajawana → Panusupan</li>
                            <li><i class="fas fa-arrow-right" style="color: var(--teal-400); font-size: 10px;"></i> Purbalingga → Kaligondang → Pengadegan → Rembang → Rajawana → Panusupan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div style="margin-top: 40px; padding: 24px; background: var(--teal-50); border-radius: var(--radius-lg); border-left: 4px solid var(--teal-600);">
        <div style="display: flex; align-items: flex-start; gap: 16px;">
            <i class="fas fa-scroll" style="font-size: 32px; color: var(--teal-600);"></i>
            <div>
                <h4 style="font-family: var(--font-display); font-size: 16px; margin-bottom: 8px; color: var(--dark);">Sumber Sejarah</h4>
                <p style="font-size: 13px; color: var(--text-muted); line-height: 1.7; margin-bottom: 8px;">
                    Nama Purbalingga dapat ditemukan dalam berbagai kitab babad, diantaranya Babad Onje, Babad Purbalingga, Babad Banyumas, dan Babad Jambukarang. 
                    Rekonstruksi sejarah juga didukung arsip-arsip peninggalan Pemerintah Hindia Belanda yang tersimpan dalam koleksi Arsip Nasional Republik Indonesia.
                </p>
                <p style="font-size: 13px; color: var(--teal-700); font-weight: 500;">
                    <i class="fas fa-gavel"></i> Peraturan Daerah No. 15 Tahun 1996 tanggal 19 November 1996 menetapkan Hari Jadi Kabupaten Purbalingga: 
                    <strong>18 Desember 1830 / 3 Rajab 1246 H / 3 Rajab 1758 Je</strong>
                </p>
            </div>
        </div>
    </div> -->
</div>

        <!-- Tab Visi Misi -->
        <div class="profil-panel" id="tab-visimisi">
            <div class="visi-misi-grid">
                <div class="visi-card visi-bg fade-in-up">
                    <div class="visi-card-icon"><i class="fas fa-eye"></i></div>
                    <h3>Visi</h3>
                    <p class="visi-text"><b>"Akselerasi Pembangunan Kolaboratif untuk Purbalingga Mandiri dan Sejahtera"</b></p>
                    <div style="margin-top:32px;padding-top:24px;border-top:1px solid rgba(255,255,255,.15);"><p style="font-size:13px;color:rgba(255,255,255,.6);line-height:1.7;">Visi ini mencerminkan tekad Kabupaten Purbalingga untuk mewujudkan masyarakat yang sejahtera secara materiil dan spiritual, berkeadilan dalam segala aspek kehidupan.</p></div>
                </div>
                <div class="visi-card misi-bg fade-in-up">
                    <div class="visi-card-icon"><i class="fas fa-tasks"></i></div>
                    <h3>Misi</h3>
                    <ul class="misi-list">
                        <li><i class="fas fa-check-circle"></i> Pemberdayaan Ekonomi Lokal Melalui Pengembangan UMKM dan Modernisasi Sektor Pertanian</li>
                        <li><i class="fas fa-check-circle"></i> Peningkatan Infrastuktur untuk Meningkatkan Konektivitas Ekonomi</li>
                        <li><i class="fas fa-check-circle"></i> Digitalisasi Pelayanan Publik untuk Meningkatkan Efisiensi dan Transparansi</li>
                        <li><i class="fas fa-check-circle"></i> Peningkatan Kualitas Pendidikan dan Kesehatan untuk Membangun SDM yang Unggul</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Tab Pejabat -->
        <div class="profil-panel" id="tab-pejabat">
            <div class="pejabat-grid">
                <div class="pejabat-card fade-in-up">
                    <div class="pejabat-photo">
                        <img src="{{ asset('img/profile/BupatiPurbalingga.png') }}" 
                            alt="Bupati Purbalingga H. Fahmi Muhammad Hanif"
                            style="width: 100%; height: 100%; object-fit: cover; aspect-ratio: 3/4;">
                    </div>
                    <div class="pejabat-info">
                        <div class="pejabat-jabatan">Bupati Purbalingga</div>
                        <div class="pejabat-name">H. Fahmi Muhammad Hanif</div>
                        <div class="pejabat-periode">Periode 2025 – 2030</div>
                        <p style="font-size:13px;color:var(--text-muted);margin-top:12px;line-height:1.6;">Bupati Purbalingga, berkomitmen mewujudkan Purbalingga yang semakin sejahtera, berkeadilan dan berdikari.</p>
                    </div>
                </div>
                
                <div class="pejabat-card fade-in-up">
                    <div class="pejabat-photo">
                        <img src="{{ asset('img/profile/WabupPurbalingga.png') }}" 
                            alt="Wakil Bupati Purbalingga Dimas Prasetyahani"
                            style="width: 100%; height: 100%; object-fit: cover; aspect-ratio: 3/4;">
                    </div>
                    <div class="pejabat-info">
                        <div class="pejabat-jabatan">Wakil Bupati Purbalingga</div>
                        <div class="pejabat-name">Dimas Prasetyahani, S.E.,M.M</div>
                        <div class="pejabat-periode">Periode 2025 – 2030</div>
                        <p style="font-size:13px;color:var(--text-muted);margin-top:12px;line-height:1.6;">Wakil Bupati Purbalingga, mendukung program pembangunan daerah yang berkelanjutan dan inklusif.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MENGENAL PURBALINGGA -->
<section class="mengenal-section section" id="mengenal">
    <div class="container">
        <div class="mengenal-card fade-in-up">
            <div class="mengenal-left">
                <div>
                    <div class="mengenal-left-label">Smart City</div>
                    <div class="mengenal-left-title">Purbalingga Digital & Terhubung</div>
                    <div class="mengenal-left-desc">Platform Smart City Purbalingga mengintegrasikan berbagai layanan dan informasi kota dalam satu ekosistem digital yang cerdas dan mudah diakses.</div>
                </div>
                <div>
                    <div class="smartcity-badge">
                        <div class="smartcity-badge-icon"><i class="fas fa-wifi"></i></div>
                        <div class="smartcity-badge-text"><strong>Smart City Purbalingga</strong><span>Kota Cerdas Untuk Semua</span></div>
                    </div>
                    <div style="display:flex;gap:12px;margin-top:16px;flex-wrap:wrap;">
                        <div style="display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.08);padding:10px 16px;border-radius:8px;"><i class="fas fa-video" style="color:var(--teal-300);"></i><span style="font-size:13px;color:rgba(255,255,255,.8);">CCTV Live</span></div>
                        <div style="display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.08);padding:10px 16px;border-radius:8px;"><i class="fas fa-map" style="color:var(--teal-300);"></i><span style="font-size:13px;color:rgba(255,255,255,.8);">Peta Informasi</span></div>
                        <div style="display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.08);padding:10px 16px;border-radius:8px;"><i class="fas fa-bell" style="color:var(--teal-300);"></i><span style="font-size:13px;color:rgba(255,255,255,.8);">Notifikasi</span></div>
                    </div>
                </div>
            </div>
            <div class="mengenal-right">
                <div class="section-label"><i class="fas fa-map-marked-alt"></i> Kenali Lebih Dekat</div>
                <h2 class="mengenal-right-title">Purbalingga<br>Smart City</h2>
                <p class="mengenal-right-desc">Platform Smart City Purbalingga mengintegrasikan berbagai layanan dan informasi kota dalam satu ekosistem digital yang cerdas dan mudah diakses.</p>
                <p class="mengenal-right-desc" style="margin-bottom:32px;">Dari Gua Lawa yang eksotis hingga Owabong yang populer, dari kuliner soto kriyik hingga industri bulu mata kelas dunia, semua ada di Purbalingga.</p>
                <a href="#" class="btn btn-primary"><i class="fas fa-map"></i> Lihat Peta Selengkapnya</a>
            </div>
        </div>
    </div>
</section>

<!-- WISATA -->
<section class="wisata-section section" id="wisata">
    <div class="container">
        <div class="section-header fade-in-up" style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:40px;">
            <div>
                <div class="section-label"><i class="fas fa-mountain"></i> Pariwisata</div>
                <h2 class="section-title">Destinasi Wisata Unggulan</h2>
                <p class="section-desc">Jelajahi keindahan alam dan budaya Purbalingga. Beli tiket langsung dan nikmati pengalaman wisata tak terlupakan.</p>
            </div>
            <a href="#" class="btn btn-outline" style="flex-shrink:0;">Lihat Semua <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="wisata-grid" id="wisataGrid"></div>
    </div>
</section>

<!-- BERITA -->
<section class="berita-section section" id="berita">
    <div class="container">
        <div class="section-header fade-in-up">
            <div class="section-label"><i class="fas fa-newspaper"></i> Informasi Terkini</div>
            <h2 class="section-title">Berita Purbalingga</h2>
        </div>
        <div class="berita-filter fade-in-up">
            <button class="filter-btn active" data-berita="semua">Semua Berita</button>
            <button class="filter-btn" data-berita="kecamatan">Berita Kecamatan</button>
            <button class="filter-btn" data-berita="desa">Berita Desa</button>
        </div>
        <div class="berita-grid">
            <div class="berita-featured fade-in-up">
                <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=600&q=80" alt="Berita" class="berita-featured-img">
                <div class="berita-featured-body">
                    <span class="berita-tag tag-kecamatan"><i class="fas fa-tag"></i> Kecamatan</span>
                    <h3 class="berita-featured-title">Pemkab Purbalingga Raih Penghargaan Smart City 2024 dari Kementerian Kominfo</h3>
                    <p class="berita-featured-desc">Kabupaten Purbalingga berhasil meraih penghargaan bergengsi Smart City 2024 dari Kementerian Komunikasi dan Informatika RI atas inovasi digitalisasi pelayanan publik yang dinilai outstanding.</p>
                    <div class="berita-meta">
                        <div class="berita-meta-item"><i class="fas fa-calendar"></i> 10 Mar 2025</div>
                        <div class="berita-meta-item"><i class="fas fa-user"></i> Humas Pemkab</div>
                        <div class="berita-meta-item"><i class="fas fa-eye"></i> 3.2K dibaca</div>
                    </div>
                </div>
            </div>
            <div class="berita-list fade-in-up">
                <div class="berita-item">
                    <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=200&q=80" alt="Berita" class="berita-item-img">
                    <div class="berita-item-body">
                        <span class="berita-tag tag-kecamatan" style="margin-bottom:6px;display:inline-flex;">Kecamatan</span>
                        <div class="berita-item-title">Festival Kuliner Banyumasan Digelar di Alun-alun Purbalingga</div>
                        <div class="berita-item-meta"><i class="fas fa-calendar"></i> 8 Mar 2025 &nbsp;·&nbsp; <i class="fas fa-eye"></i> 1.8K dibaca</div>
                    </div>
                </div>
                <div class="berita-item">
                    <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=200&q=80" alt="Berita" class="berita-item-img">
                    <div class="berita-item-body">
                        <span class="berita-tag tag-desa" style="margin-bottom:6px;display:inline-flex;">Desa</span>
                        <div class="berita-item-title">Desa Serang Raih Juara 1 Lomba Desa Wisata Tingkat Provinsi Jawa Tengah</div>
                        <div class="berita-item-meta"><i class="fas fa-calendar"></i> 5 Mar 2025 &nbsp;·&nbsp; <i class="fas fa-eye"></i> 945 dibaca</div>
                    </div>
                </div>
                <div class="berita-item">
                    <img src="https://images.unsplash.com/photo-1515162305285-0293e4767cc2?w=200&q=80" alt="Berita" class="berita-item-img">
                    <div class="berita-item-body">
                        <span class="berita-tag tag-kecamatan" style="margin-bottom:6px;display:inline-flex;">Kecamatan</span>
                        <div class="berita-item-title">Pembangunan Infrastruktur Jalan Kecamatan Kemangkon Capai 95%</div>
                        <div class="berita-item-meta"><i class="fas fa-calendar"></i> 3 Mar 2025 &nbsp;·&nbsp; <i class="fas fa-eye"></i> 712 dibaca</div>
                    </div>
                </div>
                <div class="berita-item">
                    <img src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=200&q=80" alt="Berita" class="berita-item-img">
                    <div class="berita-item-body">
                        <span class="berita-tag tag-desa" style="margin-bottom:6px;display:inline-flex;">Desa</span>
                        <div class="berita-item-title">BUMDes Desa Karangjambe Ekspor Produk Olahan Kelapa ke Timur Tengah</div>
                        <div class="berita-item-meta"><i class="fas fa-calendar"></i> 1 Mar 2025 &nbsp;·&nbsp; <i class="fas fa-eye"></i> 634 dibaca</div>
                    </div>
                </div>
                <div style="text-align:center;padding-top:8px;"><a href="#" class="btn btn-ghost"><i class="fas fa-arrow-right"></i> Lihat Semua Berita</a></div>
            </div>
        </div>
    </div>
</section>

<!-- PELAYANAN PUBLIK -->
<section class="pelayanan-section section" id="pelayanan">
    <div class="container">
        <div class="section-header centered fade-in-up">
            <div class="section-label"><i class="fas fa-hands-helping"></i> Layanan Digital</div>
            <h2 class="section-title">Pelayanan Publik Digital</h2>
            <p class="section-desc">Akses berbagai layanan pemerintah Purbalingga secara online, mudah, cepat, dan transparan.</p>
        </div>
        <div class="pelayanan-grid" id="pelayananGrid"></div>
    </div>
</section>

<!-- EVENT -->
<section class="event-section section" id="event">
    <div class="container">
        <div class="section-header fade-in-up" style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:40px;">
            <div>
                <div class="section-label"><i class="fas fa-calendar-alt"></i> Agenda Kota</div>
                <h2 class="section-title">Event & Agenda Purbalingga</h2>
                <p class="section-desc">Festival budaya, acara pemerintahan, dan kegiatan wisata terkini di Purbalingga.</p>
            </div>
            <a href="#" class="btn btn-outline" style="flex-shrink:0;border-color:rgba(255,255,255,.3);color:rgba(255,255,255,.8);">Kalender Lengkap <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="event-grid">
            <div class="event-card fade-in-up">
                <div class="event-card-img-wrap">
                    <img src="https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?w=600&q=80" alt="Event" class="event-card-img">
                    <div class="event-date-badge"><div class="event-date-day">15</div><div class="event-date-mon">Apr</div></div>
                </div>
                <div class="event-card-body">
                    <div class="event-category">Festival Daerah</div>
                    <h3 class="event-title">Festival Daerah Purbalingga 2025</h3>
                    <div class="event-info">
                        <div class="event-info-item"><i class="fas fa-clock"></i> 09:00 - 22:00 WIB</div>
                        <div class="event-info-item"><i class="fas fa-map-marker-alt"></i> Alun-alun Purbalingga</div>
                        <div class="event-info-item"><i class="fas fa-users"></i> Dinas Pariwisata & Kebudayaan</div>
                    </div>
                </div>
            </div>
            <div class="event-card fade-in-up">
                <div class="event-card-img-wrap">
                    <img src="https://images.unsplash.com/photo-1605810230434-7631ac76ec81?w=600&q=80" alt="Event" class="event-card-img">
                    <div class="event-date-badge"><div class="event-date-day">22</div><div class="event-date-mon">Apr</div></div>
                </div>
                <div class="event-card-body">
                    <div class="event-category">Acara Budaya</div>
                    <h3 class="event-title">Pagelaran Seni Wayang Kulit Semalam Suntuk</h3>
                    <div class="event-info">
                        <div class="event-info-item"><i class="fas fa-clock"></i> 19:00 - 05:00 WIB</div>
                        <div class="event-info-item"><i class="fas fa-map-marker-alt"></i> Pendopo Dipokusumo</div>
                        <div class="event-info-item"><i class="fas fa-users"></i> Dinas Kebudayaan</div>
                    </div>
                </div>
            </div>
            <div class="event-card fade-in-up">
                <div class="event-card-img-wrap">
                    <img src="https://images.unsplash.com/photo-1551524559-8af4e6624178?w=600&q=80" alt="Event" class="event-card-img">
                    <div class="event-date-badge"><div class="event-date-day">3</div><div class="event-date-mon">Mei</div></div>
                </div>
                <div class="event-card-body">
                    <div class="event-category">Event Wisata</div>
                    <h3 class="event-title">Purbalingga Trail Run 2025</h3>
                    <div class="event-info">
                        <div class="event-info-item"><i class="fas fa-clock"></i> 05:00 - 12:00 WIB</div>
                        <div class="event-info-item"><i class="fas fa-map-marker-alt"></i> Start: Gunung Slamet</div>
                        <div class="event-info-item"><i class="fas fa-users"></i> Dispora Purbalingga</div>
                    </div>
                </div>
            </div>
            <div class="event-card fade-in-up">
                <div class="event-card-img-wrap">
                    <img src="https://images.unsplash.com/photo-1560439513-74b037a25d84?w=600&q=80" alt="Event" class="event-card-img">
                    <div class="event-date-badge"><div class="event-date-day">10</div><div class="event-date-mon">Mei</div></div>
                </div>
                <div class="event-card-body">
                    <div class="event-category">Kegiatan Pemerintah</div>
                    <h3 class="event-title">Musrenbang RKPD 2026 Kabupaten Purbalingga</h3>
                    <div class="event-info">
                        <div class="event-info-item"><i class="fas fa-clock"></i> 08:00 - 16:00 WIB</div>
                        <div class="event-info-item"><i class="fas fa-map-marker-alt"></i> Gedung Setda</div>
                        <div class="event-info-item"><i class="fas fa-users"></i> Bappeda Purbalingga</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PENGUMUMAN -->
<section class="pengumuman-section section" id="pengumuman">
    <div class="container">
        <div class="section-header fade-in-up" style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:40px;">
            <div>
                <div class="section-label"><i class="fas fa-bullhorn"></i> Informasi Penting</div>
                <h2 class="section-title">Pengumuman Penting</h2>
                <p class="section-desc">Informasi dan pengumuman resmi terbaru dari Pemerintah Kabupaten Purbalingga.</p>
            </div>
            <a href="#" class="btn btn-outline" style="flex-shrink:0;">Semua Pengumuman <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="pengumuman-grid">
            <div class="pengumuman-list fade-in-up">
                <div class="pengumuman-item"><div class="pengumuman-priority priority-high"></div><div class="pengumuman-num">01</div><div class="pengumuman-content"><div class="pengumuman-title">Jadwal Seleksi CPNS Kabupaten Purbalingga Tahun 2025</div><div class="pengumuman-desc">Pemerintah Kabupaten Purbalingga membuka seleksi CPNS 2025 untuk 312 formasi. Pendaftaran dibuka 1-15 April 2025.</div><div class="pengumuman-footer-meta"><span><i class="fas fa-calendar"></i> 10 Mar 2025</span><span><i class="fas fa-building"></i> BKPSDM</span><span style="color:#ef4444;font-weight:600;"><i class="fas fa-exclamation-circle"></i> Penting</span></div></div></div>
                <div class="pengumuman-item"><div class="pengumuman-priority priority-medium"></div><div class="pengumuman-num">02</div><div class="pengumuman-content"><div class="pengumuman-title">Pemeliharaan Sistem SIPD RI: Layanan Akan Terganggu 12-13 Maret 2025</div><div class="pengumuman-desc">Pelaksanaan maintenance SIPD RI pada 12-13 Maret 2025, Pkl 00.00 – 06.00 WIB. Harap maklum atas ketidaknyamanan.</div><div class="pengumuman-footer-meta"><span><i class="fas fa-calendar"></i> 9 Mar 2025</span><span><i class="fas fa-building"></i> Diskominfo</span></div></div></div>
                <div class="pengumuman-item"><div class="pengumuman-priority priority-medium"></div><div class="pengumuman-num">03</div><div class="pengumuman-content"><div class="pengumuman-title">Perubahan Tarif Retribusi Parkir Wilayah Purbalingga Mulai 1 April 2025</div><div class="pengumuman-desc">Sesuai Perda No.3 Tahun 2025, tarif retribusi parkir akan mengalami penyesuaian mulai 1 April 2025.</div><div class="pengumuman-footer-meta"><span><i class="fas fa-calendar"></i> 7 Mar 2025</span><span><i class="fas fa-building"></i> Dishub</span></div></div></div>
                <div class="pengumuman-item"><div class="pengumuman-priority priority-low"></div><div class="pengumuman-num">04</div><div class="pengumuman-content"><div class="pengumuman-title">Penerimaan Siswa Baru (PPDB) SMP Negeri Tahun Ajaran 2025/2026</div><div class="pengumuman-desc">PPDB Online SMP Negeri dibuka mulai 20 Juni 2025 melalui ppdb.purbalinggakab.go.id.</div><div class="pengumuman-footer-meta"><span><i class="fas fa-calendar"></i> 5 Mar 2025</span><span><i class="fas fa-building"></i> Dinas Pendidikan</span></div></div></div>
                <div class="pengumuman-item"><div class="pengumuman-priority priority-low"></div><div class="pengumuman-num">05</div><div class="pengumuman-content"><div class="pengumuman-title">Pembayaran PBB-P2 Tahun 2025: Dapatkan Diskon 10% Bayar Sebelum Juni</div><div class="pengumuman-desc">Wajib pajak yang melunasi PBB-P2 sebelum 30 Juni 2025 akan mendapat diskon 10%.</div><div class="pengumuman-footer-meta"><span><i class="fas fa-calendar"></i> 3 Mar 2025</span><span><i class="fas fa-building"></i> BPKPAD</span></div></div></div>
            </div>
            <div class="pengumuman-sidebar fade-in-up">
                <div class="pengumuman-sidebar-card">
                    <div class="pengumuman-sidebar-title"><i class="fas fa-calendar-week" style="color:var(--teal-500);margin-right:8px;"></i>Agenda Minggu Ini</div>
                    <div style="padding:12px 0;border-bottom:1px solid var(--border);display:flex;gap:12px;align-items:center;"><div style="background:var(--teal-50);color:var(--teal-700);border-radius:8px;padding:8px;text-align:center;min-width:44px;"><div style="font-size:18px;font-weight:700;font-family:var(--font-display);">10</div><div style="font-size:10px;text-transform:uppercase;letter-spacing:1px;">Mar</div></div><div><div style="font-size:13.5px;font-weight:600;color:var(--text-dark);">Rapat Koordinasi Pembangunan Daerah</div><div style="font-size:12px;color:var(--text-muted);margin-top:2px;"><i class="fas fa-clock"></i> 09:00 WIB</div></div></div>
                    <div style="padding:12px 0;border-bottom:1px solid var(--border);display:flex;gap:12px;align-items:center;"><div style="background:var(--teal-50);color:var(--teal-700);border-radius:8px;padding:8px;text-align:center;min-width:44px;"><div style="font-size:18px;font-weight:700;font-family:var(--font-display);">12</div><div style="font-size:10px;text-transform:uppercase;letter-spacing:1px;">Mar</div></div><div><div style="font-size:13.5px;font-weight:600;color:var(--text-dark);">Sosialisasi Program JKN Masyarakat</div><div style="font-size:12px;color:var(--text-muted);margin-top:2px;"><i class="fas fa-clock"></i> 13:00 WIB</div></div></div>
                    <div style="padding:12px 0;border-bottom:1px solid var(--border);display:flex;gap:12px;align-items:center;"><div style="background:var(--teal-50);color:var(--teal-700);border-radius:8px;padding:8px;text-align:center;min-width:44px;"><div style="font-size:18px;font-weight:700;font-family:var(--font-display);">14</div><div style="font-size:10px;text-transform:uppercase;letter-spacing:1px;">Mar</div></div><div><div style="font-size:13.5px;font-weight:600;color:var(--text-dark);">Pasar Rakyat Ramadan Purbalingga</div><div style="font-size:12px;color:var(--text-muted);margin-top:2px;"><i class="fas fa-clock"></i> 08:00 WIB</div></div></div>
                    <div style="padding:12px 0;display:flex;gap:12px;align-items:center;"><div style="background:var(--teal-50);color:var(--teal-700);border-radius:8px;padding:8px;text-align:center;min-width:44px;"><div style="font-size:18px;font-weight:700;font-family:var(--font-display);">15</div><div style="font-size:10px;text-transform:uppercase;letter-spacing:1px;">Mar</div></div><div><div style="font-size:13.5px;font-weight:600;color:var(--text-dark);">Festival UMKM & Kuliner Nusantara</div><div style="font-size:12px;color:var(--text-muted);margin-top:2px;"><i class="fas fa-clock"></i> 10:00 WIB</div></div></div>
                </div>
                <div class="pengumuman-sidebar-card" style="background:linear-gradient(135deg,var(--teal-600),var(--teal-800));color:white;border-color:transparent;">
                    <div style="font-weight:700;margin-bottom:12px;font-size:15px;"><i class="fas fa-headset" style="margin-right:8px;"></i>Pusat Pengaduan</div>
                    <p style="font-size:13.5px;opacity:.85;line-height:1.6;margin-bottom:20px;">Ada laporan atau pengaduan? Kami siap mendengarkan dan membantu Anda.</p>
                    <a href="https://lapor.go.id" target="_blank" class="btn" style="background:rgba(255,255,255,.15);color:white;border:1px solid rgba(255,255,255,.3);width:100%;justify-content:center;"><i class="fas fa-paper-plane"></i> Lapor Mas Bupati</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATISTIK -->
<section class="statistik-section section" id="statistik">
    <div class="container" style="position:relative;z-index:1;">
        <div class="section-header fade-in-up">
            <div class="section-label"><i class="fas fa-chart-bar"></i> Data BPS & Pemkab</div>
            <h2 class="section-title">Statistik Kota Purbalingga</h2>
            <p class="section-desc">Data dan statistik resmi Kabupaten Purbalingga berdasarkan Badan Pusat Statistik dan sumber pemerintah.</p>
        </div>
        <div class="statistik-grid">
            <div class="statistik-card fade-in-up"><div class="statistik-icon"><i class="fas fa-users"></i></div><div class="statistik-num">920<span class="statistik-unit">rb</span></div><div class="statistik-label">Jumlah Penduduk</div></div>
            <div class="statistik-card fade-in-up"><div class="statistik-icon"><i class="fas fa-map"></i></div><div class="statistik-num">1.183<span class="statistik-unit">/km²</span></div><div class="statistik-label">Kepadatan Penduduk</div></div>
            <div class="statistik-card fade-in-up"><div class="statistik-icon"><i class="fas fa-th-large"></i></div><div class="statistik-num">18</div><div class="statistik-label">Jumlah Kecamatan</div></div>
            <div class="statistik-card fade-in-up"><div class="statistik-icon"><i class="fas fa-home"></i></div><div class="statistik-num">239</div><div class="statistik-label">Jumlah Desa/Kelurahan</div></div>
            <div class="statistik-card fade-in-up"><div class="statistik-icon"><i class="fas fa-ruler-combined"></i></div><div class="statistik-num">777<span class="statistik-unit">km²</span></div><div class="statistik-label">Luas Wilayah</div></div>
            <div class="statistik-card fade-in-up"><div class="statistik-icon"><i class="fas fa-chart-line"></i></div><div class="statistik-num">69.8</div><div class="statistik-label">IPM Purbalingga</div></div>
            <div class="statistik-card fade-in-up"><div class="statistik-icon"><i class="fas fa-coins"></i></div><div class="statistik-num">22<span class="statistik-unit">jt</span></div><div class="statistik-label">PDRB Per Kapita</div></div>
            <div class="statistik-card fade-in-up"><div class="statistik-icon"><i class="fas fa-briefcase"></i></div><div class="statistik-num">478<span class="statistik-unit">rb</span></div><div class="statistik-label">Angkatan Kerja</div></div>
        </div>
        <div class="statistik-charts fade-in-up">
            <div class="statistik-chart-card">
                <div class="chart-title"><i class="fas fa-graduation-cap" style="color:var(--teal-300);margin-right:8px;"></i>Tingkat Pendidikan</div>
                <div class="chart-bar-list">
                    <div class="chart-bar-item"><div class="chart-bar-header"><span>Tidak / Belum Sekolah</span><span>12%</span></div><div class="chart-bar-track"><div class="chart-bar-fill" style="width:12%;background:#94a3b8;"></div></div></div>
                    <div class="chart-bar-item"><div class="chart-bar-header"><span>SD / Sederajat</span><span>38%</span></div><div class="chart-bar-track"><div class="chart-bar-fill" style="width:38%;background:#64748b;"></div></div></div>
                    <div class="chart-bar-item"><div class="chart-bar-header"><span>SMP / Sederajat</span><span>22%</span></div><div class="chart-bar-track"><div class="chart-bar-fill" style="width:22%;background:#0d9488;"></div></div></div>
                    <div class="chart-bar-item"><div class="chart-bar-header"><span>SMA / SMK</span><span>20%</span></div><div class="chart-bar-track"><div class="chart-bar-fill" style="width:20%;background:#0f766e;"></div></div></div>
                    <div class="chart-bar-item"><div class="chart-bar-header"><span>Diploma / Sarjana</span><span>8%</span></div><div class="chart-bar-track"><div class="chart-bar-fill" style="width:8%;background:#2dd4bf;"></div></div></div>
                </div>
            </div>
            <div class="statistik-chart-card">
                <div class="chart-title"><i class="fas fa-industry" style="color:var(--teal-300);margin-right:8px;"></i>Sektor Ekonomi Utama</div>
                <div class="chart-bar-list">
                    <div class="chart-bar-item"><div class="chart-bar-header"><span>Industri Pengolahan</span><span>42%</span></div><div class="chart-bar-track"><div class="chart-bar-fill" style="width:42%;background:#0d9488;"></div></div></div>
                    <div class="chart-bar-item"><div class="chart-bar-header"><span>Pertanian & Kehutanan</span><span>28%</span></div><div class="chart-bar-track"><div class="chart-bar-fill" style="width:28%;background:#16a34a;"></div></div></div>
                    <div class="chart-bar-item"><div class="chart-bar-header"><span>Perdagangan</span><span>16%</span></div><div class="chart-bar-track"><div class="chart-bar-fill" style="width:16%;background:#2dd4bf;"></div></div></div>
                    <div class="chart-bar-item"><div class="chart-bar-header"><span>Pariwisata & Jasa</span><span>9%</span></div><div class="chart-bar-track"><div class="chart-bar-fill" style="width:9%;background:#d4a853;"></div></div></div>
                    <div class="chart-bar-item"><div class="chart-bar-header"><span>Lainnya</span><span>5%</span></div><div class="chart-bar-track"><div class="chart-bar-fill" style="width:5%;background:#94a3b8;"></div></div></div>
                </div>
            </div>
        </div>
        <div style="text-align:center;margin-top:40px;" class="fade-in-up">
            <p style="color:rgba(255,255,255,.5);font-size:13px;margin-bottom:16px;"><i class="fas fa-info-circle"></i> Data diperbarui berdasarkan BPS Kabupaten Purbalingga — 2025</p>
            <a href="https://purbalinggakab.bps.go.id" target="_blank" class="btn btn-outline" style="border-color:rgba(255,255,255,.3);color:rgba(255,255,255,.8);"><i class="fas fa-chart-line"></i> Lihat Data Lengkap BPS</a>
        </div>
    </div>
</section>
@endsection