// Data (Bisa dipindah ke controller nanti)
const wisataData = [
    {nama:'Owabong Water Park',kategori:'Wisata Air',gambar:'https://images.unsplash.com/photo-1575483434869-ba0f14ac5b68?w=600&q=80',lokasi:'Kec. Bojongsari, Purbalingga',kecamatan:'Bojongsari',deskripsi:'Objek wisata air terpopuler di Purbalingga dengan berbagai wahana seru dan kolam renang modern yang menjadi favorit keluarga.',deskripsi_panjang:'Owabong (Obyek Wisata Air Bojongsari) adalah taman air terbesar dan terpopuler di Kabupaten Purbalingga. Dengan luas area lebih dari 5 hektar, Owabong menawarkan berbagai wahana air yang seru dan aman untuk seluruh keluarga.',harga_min:35000,harga_dewasa:50000,harga_anak:35000,rating:4.5,ulasan:2847,jam_buka:'08:00 – 17:00 WIB',fasilitas:'Parkir, Mushola, Food Court',kontak:'(0281) 892234'},
    {nama:'Gua Lawa',kategori:'Wisata Alam',gambar:'https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=600&q=80',lokasi:'Kec. Karangreja, Purbalingga',kecamatan:'Karangreja',deskripsi:'Gua alami yang menakjubkan dengan stalaktit dan stalagmit indah, serta ribuan kelelawar yang menjadi daya tarik utama.',deskripsi_panjang:'Gua Lawa merupakan gua alam yang berada di kaki Gunung Slamet. Gua ini memiliki panjang sekitar 1,5 km dengan stalaktit dan stalagmit yang terbentuk selama ribuan tahun.',harga_min:10000,harga_dewasa:15000,harga_anak:10000,rating:4.3,ulasan:1205,jam_buka:'08:00 – 16:00 WIB',fasilitas:'Parkir, Guide Lokal, Warung',kontak:'(0281) 894560'},
    {nama:'Bukit Pertapaan',kategori:'Wisata Budaya',gambar:'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=600&q=80',lokasi:'Kec. Mrebet, Purbalingga',kecamatan:'Mrebet',deskripsi:'Destinasi wisata alam dan budaya dengan pemandangan kota Purbalingga dari ketinggian, dilengkapi situs sejarah dan area meditasi.',deskripsi_panjang:'Bukit Pertapaan adalah destinasi wisata alam yang berada di ketinggian dengan pemandangan Kabupaten Purbalingga yang memukau.',harga_min:5000,harga_dewasa:10000,harga_anak:5000,rating:4.2,ulasan:876,jam_buka:'07:00 – 17:00 WIB',fasilitas:'Parkir, Shelter, Warung',kontak:'-'},
    {nama:'Puncak Batur Agung',kategori:'Wisata Alam',gambar:'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=600&q=80',lokasi:'Kec. Karangreja, Purbalingga',kecamatan:'Karangreja',deskripsi:'Puncak pegunungan dengan panorama alam spektakuler, menjadi destinasi favorit para pendaki dan pecinta alam Jawa Tengah.',deskripsi_panjang:'Puncak Batur Agung menawarkan pengalaman trekking yang menantang dengan hadiah pemandangan alam yang luar biasa di puncaknya.',harga_min:15000,harga_dewasa:20000,harga_anak:15000,rating:4.6,ulasan:534,jam_buka:'06:00 – 18:00 WIB',fasilitas:'Parkir, Rest Area, Pemandu',kontak:'0812-3456-7890'},
    {nama:'Kampung Wisata Serang',kategori:'Wisata Budaya',gambar:'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&q=80',lokasi:'Desa Serang, Purbalingga',kecamatan:'Karangreja',deskripsi:'Kampung wisata berbasis budaya lokal dengan pengalaman membuat kerajinan, melihat proses industri bulu mata, dan mencicipi kuliner khas.',deskripsi_panjang:'Kampung Wisata Serang adalah destinasi agrowisata dan budaya yang memperkenalkan kekayaan lokal Purbalingga.',harga_min:25000,harga_dewasa:35000,harga_anak:25000,rating:4.4,ulasan:412,jam_buka:'09:00 – 16:00 WIB',fasilitas:'Parkir, Restoran, Souvenir',kontak:'0813-2345-6789'},
    {nama:'Air Terjun Curug Orog',kategori:'Wisata Alam',gambar:'https://images.unsplash.com/photo-1432405972618-c60b0225b8f9?w=600&q=80',lokasi:'Kec. Pengadegan, Purbalingga',kecamatan:'Pengadegan',deskripsi:'Air terjun alami yang tersembunyi di tengah hutan hijau, menjadi surga tersembunyi bagi pencinta wisata alam.',deskripsi_panjang:'Curug Orog adalah air terjun cantik yang tersembunyi di dalam hutan lebat Kecamatan Pengadegan. Dengan ketinggian sekitar 25 meter.',harga_min:5000,harga_dewasa:10000,harga_anak:5000,rating:4.1,ulasan:298,jam_buka:'07:00 – 17:00 WIB',fasilitas:'Parkir, Warung, Area Selfie',kontak:'-'}
];

const pelayananData = [
    {nama:'LPSE',deskripsi:'Layanan Pengadaan Secara Elektronik',icon:'fas fa-file-contract',url:'https://lpse.purbalinggakab.go.id'},
    {nama:'Open Data',deskripsi:'Portal Data Terbuka Purbalingga',icon:'fas fa-database',url:'https://data.purbalinggakab.go.id'},
    {nama:'PPID',deskripsi:'Pejabat Pengelola Informasi & Dokumentasi',icon:'fas fa-folder-open',url:'https://ppid.purbalinggakab.go.id'},
    {nama:'Lapor Mas Bupati',deskripsi:'Kanal Pengaduan & Aspirasi Masyarakat',icon:'fas fa-comments',url:'https://lapor.go.id'},
    {nama:'JDIH',deskripsi:'Jaringan Dokumentasi & Informasi Hukum',icon:'fas fa-balance-scale',url:'https://jdih.purbalinggakab.go.id'},
    {nama:'SIPD RI',deskripsi:'Sistem Informasi Pemerintah Daerah',icon:'fas fa-landmark',url:'https://sipd.kemendagri.go.id'},
    {nama:'SiCantik',deskripsi:'Sistem Cerdas Perizinan Terintegrasi',icon:'fas fa-id-card',url:'#'},
    {nama:'OSS Indonesia',deskripsi:'Online Single Submission Perizinan Usaha',icon:'fas fa-briefcase',url:'https://oss.go.id'},
    {nama:'SIMHP',deskripsi:'Sistem Informasi Manajemen Hasil Pengawasan',icon:'fas fa-search',url:'#'},
    {nama:'RTH Purbalingga',deskripsi:'Ruang Terbuka Hijau Kota Purbalingga',icon:'fas fa-tree',url:'#'},
    {nama:'Radio LPPL',deskripsi:'Radio Publik Lokal Purbalingga',icon:'fas fa-radio',url:'#'},
    {nama:'Bang Toha',deskripsi:'Pelayanan Administrasi Online',icon:'fas fa-user-circle',url:'#'},
    {nama:'Survey',deskripsi:'Survei Kepuasan Masyarakat',icon:'fas fa-poll',url:'#'},
    {nama:'SAKIP',deskripsi:'Sistem Akuntabilitas Kinerja Pemerintah',icon:'fas fa-chart-line',url:'#'},
    {nama:'Si-INTAN',deskripsi:'Sistem Informasi Pengaduan Online',icon:'fas fa-headset',url:'#'},
    {nama:'SIRUP',deskripsi:'Sistem Informasi Rencana Umum Pengadaan',icon:'fas fa-shopping-basket',url:'https://sirup.lkpp.go.id'}
];

document.addEventListener('DOMContentLoaded', function() {
    // Render Wisata
    const wisataGrid = document.getElementById('wisataGrid');
    if (wisataGrid) {
        wisataData.forEach((w, i) => {
            wisataGrid.innerHTML += `
                <div class="wisata-card fade-in-up" onclick="openWisataModal(${i})">
                    <div class="wisata-card-img-wrap">
                        <img src="${w.gambar}" alt="${w.nama}" class="wisata-card-img">
                        <span class="wisata-card-badge">${w.kategori}</span>
                        <span class="wisata-card-ticket"><i class="fas fa-ticket-alt"></i> Beli Tiket</span>
                    </div>
                    <div class="wisata-card-body">
                        <h3 class="wisata-card-name">${w.nama}</h3>
                        <div class="wisata-card-location"><i class="fas fa-map-marker-alt" style="color:var(--teal-500);"></i> ${w.lokasi}</div>
                        <p class="wisata-card-desc">${w.deskripsi}</p>
                        <div class="wisata-card-footer">
                            <div class="wisata-rating"><i class="fas fa-star"></i> ${w.rating} <span style="color:var(--text-muted);font-weight:400;">(${w.ulasan.toLocaleString('id-ID')} ulasan)</span></div>
                            <div class="wisata-card-price">Mulai Rp ${w.harga_min.toLocaleString('id-ID')}</div>
                        </div>
                    </div>
                </div>`;
        });
    }

    // Render Pelayanan
    const pelayananGrid = document.getElementById('pelayananGrid');
    if (pelayananGrid) {
        pelayananData.forEach(p => {
            pelayananGrid.innerHTML += `
                <a href="${p.url}" class="pelayanan-card fade-in-up" target="${p.url.startsWith('http') ? '_blank' : '_self'}">
                    <div class="pelayanan-icon"><i class="${p.icon}"></i></div>
                    <div class="pelayanan-name">${p.nama}</div>
                    <div class="pelayanan-desc">${p.deskripsi}</div>
                </a>`;
        });
    }

    // Navbar scroll
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 50);
    });

    // Search
    const searchTrigger = document.getElementById('searchTrigger');
    const searchOverlay = document.getElementById('searchOverlay');
    const searchClose = document.getElementById('searchClose');
    const searchInput = document.getElementById('searchInput');

    if (searchTrigger && searchOverlay) {
        searchTrigger.addEventListener('click', () => {
            searchOverlay.classList.add('active');
            setTimeout(() => searchInput?.focus(), 300);
        });

        if (searchClose) {
            searchClose.addEventListener('click', () => searchOverlay.classList.remove('active'));
        }

        searchOverlay.addEventListener('click', e => {
            if (e.target === searchOverlay) searchOverlay.classList.remove('active');
        });
    }

    // Search category tags
    document.querySelectorAll('.search-cat-tag').forEach(tag => {
        tag.addEventListener('click', () => {
            document.querySelectorAll('.search-cat-tag').forEach(t => t.classList.remove('active'));
            tag.classList.add('active');
        });
    });

    // Mobile menu
    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobileMenu');

    if (hamburger && mobileMenu) {
        hamburger.addEventListener('click', () => mobileMenu.classList.toggle('active'));
        mobileMenu.addEventListener('click', e => {
            if (e.target === mobileMenu) mobileMenu.classList.remove('active');
        });

        document.querySelectorAll('.mobile-nav-links a').forEach(link => {
            link.addEventListener('click', () => mobileMenu.classList.remove('active'));
        });
    }

    // Profil tabs
    document.querySelectorAll('.profil-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.profil-tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.profil-panel').forEach(p => p.classList.remove('active'));
            tab.classList.add('active');
            const panel = document.getElementById('tab-' + tab.dataset.tab);
            if (panel) {
                panel.classList.add('active');
                panel.querySelectorAll('.fade-in-up').forEach(el => {
                    el.classList.remove('visible');
                    setTimeout(() => el.classList.add('visible'), 50);
                });
            }
        });
    });

    // Berita filter
    document.querySelectorAll('[data-berita]').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('[data-berita]').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        });
    });

    // Scroll top
    const scrollTopBtn = document.getElementById('scrollTop');
    if (scrollTopBtn) {
        window.addEventListener('scroll', () => {
            scrollTopBtn.classList.toggle('visible', window.scrollY > 400);
        });

        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Fade in observer
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                setTimeout(() => entry.target.classList.add('visible'), i * 80);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -60px 0px' });

    document.querySelectorAll('.fade-in-up').forEach(el => observer.observe(el));

    // Escape key
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            if (searchOverlay) searchOverlay.classList.remove('active');
            if (mobileMenu) mobileMenu.classList.remove('active');
            if (wisataModal) wisataModal.classList.remove('active');
        }
    });

    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', e => {
            const target = document.querySelector(anchor.getAttribute('href'));
            if (target) {
                e.preventDefault();
                window.scrollTo({ top: target.offsetTop - 80, behavior: 'smooth' });
            }
        });
    });

    // Active nav
    const sections = document.querySelectorAll('section[id]');
    window.addEventListener('scroll', () => {
        let current = '';
        sections.forEach(s => {
            if (window.scrollY >= s.offsetTop - 100) current = s.id;
        });
        document.querySelectorAll('.nav-link').forEach(link => {
            link.classList.toggle('active', link.getAttribute('href') === '#' + current);
        });
    });
});

// Wisata modal functions (global)
function openWisataModal(index) {
    const w = wisataData[index];
    const modalContent = document.getElementById('modalContent');
    const wisataModal = document.getElementById('wisataModal');

    if (modalContent && wisataModal) {
        modalContent.innerHTML = `
            <img src="${w.gambar}" alt="${w.nama}" class="modal-img">
            <div class="modal-body">
                <div class="modal-cat"><i class="fas fa-tag"></i> ${w.kategori}</div>
                <h2 class="modal-title">${w.nama}</h2>
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:16px;">
                    <i class="fas fa-map-marker-alt" style="color:var(--teal-500);"></i>
                    <span style="color:var(--text-muted);font-size:14px;">${w.lokasi}</span>
                    <span style="margin-left:auto;display:flex;align-items:center;gap:4px;color:#f59e0b;font-weight:600;"><i class="fas fa-star"></i> ${w.rating} (${w.ulasan.toLocaleString('id-ID')} ulasan)</span>
                </div>
                <p class="modal-desc">${w.deskripsi_panjang || w.deskripsi}</p>
                <div class="modal-info-grid">
                    <div class="modal-info-item"><div class="modal-info-label">Jam Buka</div><div class="modal-info-value">${w.jam_buka}</div></div>
                    <div class="modal-info-item"><div class="modal-info-label">Fasilitas</div><div class="modal-info-value">${w.fasilitas}</div></div>
                    <div class="modal-info-item"><div class="modal-info-label">Kontak</div><div class="modal-info-value">${w.kontak}</div></div>
                    <div class="modal-info-item"><div class="modal-info-label">Kecamatan</div><div class="modal-info-value">${w.kecamatan}</div></div>
                </div>
                <div class="modal-ticket">
                    <div class="modal-ticket-title"><i class="fas fa-ticket-alt" style="margin-right:8px;"></i>Tiket Masuk</div>
                    <div class="modal-ticket-grid">
                        <div class="modal-ticket-type"><div class="modal-ticket-type-name">Dewasa</div><div class="modal-ticket-type-price">Rp ${w.harga_dewasa.toLocaleString('id-ID')}</div></div>
                        <div class="modal-ticket-type"><div class="modal-ticket-type-name">Anak-anak</div><div class="modal-ticket-type-price">Rp ${w.harga_anak.toLocaleString('id-ID')}</div></div>
                    </div>
                    <button onclick="alert('Fitur pembelian tiket akan segera tersedia!')" class="btn btn-gold" style="width:100%;justify-content:center;"><i class="fas fa-shopping-cart"></i> Beli Tiket Sekarang</button>
                </div>
            </div>`;
        wisataModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeWisataModal() {
    const wisataModal = document.getElementById('wisataModal');
    if (wisataModal) {
        wisataModal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

// Search functionality untuk main search
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('mainSearchInput');
    const searchBtn = document.getElementById('mainSearchBtn');
    const searchCats = document.querySelectorAll('.search-cat');
    
    // Active category toggle
    searchCats.forEach(cat => {
        cat.addEventListener('click', function() {
            searchCats.forEach(c => c.classList.remove('active'));
            this.classList.add('active');
        });
    });
    
    // Search function
    function performSearch() {
        const keyword = searchInput.value.trim();
        const activeCat = document.querySelector('.search-cat.active')?.dataset.cat || 'semua';
        
        if (keyword === '') {
            alert('Silakan masukkan kata kunci pencarian');
            return;
        }
        
        // Redirect ke halaman pencarian (sesuaikan dengan route Laravel Anda)
        window.location.href = `/search?q=${encodeURIComponent(keyword)}&cat=${activeCat}`;
        
        // Atau jika ingin scroll ke section tertentu:
        // searchAndScroll(keyword, activeCat);
    }
    
    // Search button click
    searchBtn.addEventListener('click', performSearch);
    
    // Enter key on input
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            performSearch();
        }
    });
    
    // Optional: search suggestions atau highlight konten
    function searchAndScroll(keyword, category) {
        // Implementasi jika ingin mencari di halaman yang sama
        console.log('Searching for:', keyword, 'in category:', category);
        // Bisa tambahkan logic untuk scroll ke section tertentu
    }
});

