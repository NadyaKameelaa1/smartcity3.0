<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portal Informasi Kabupaten Purbalingga</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
  --teal-50:#f0fdfa;--teal-100:#ccfbf1;--teal-200:#99f6e4;--teal-300:#5eead4;
  --teal-400:#2dd4bf;--teal-500:#14b8a6;--teal-600:#0d9488;--teal-700:#0f766e;
  --teal-800:#115e56;--teal-900:#134e4a;--teal-950:#042f2e;
  --gold:#d4a853;--cream:#faf8f3;--dark:#0a1a18;--text-dark:#1a2e2c;
  --text-muted:#5a7a76;--border:#e0f0ee;
  --font-display:'Playfair Display',Georgia,serif;--font-body:'DM Sans',sans-serif;
  --radius-sm:8px;--radius-md:16px;--radius-lg:24px;--radius-xl:32px;
  --shadow-sm:0 2px 8px rgba(14,148,136,.08);--shadow-md:0 8px 32px rgba(14,148,136,.12);
  --shadow-lg:0 20px 60px rgba(14,148,136,.16);--shadow-card:0 4px 24px rgba(0,0,0,.08);
  --transition:all .3s cubic-bezier(.4,0,.2,1);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:var(--font-body);color:var(--text-dark);background:var(--cream);overflow-x:hidden;line-height:1.6}
a{text-decoration:none;color:inherit}
img{max-width:100%;display:block}
h1,h2,h3,h4{font-family:var(--font-display);line-height:1.2}
.container{max-width:1280px;margin:0 auto;padding:0 24px}
.section{padding:96px 0}
.section-label{font-size:11px;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--teal-600);display:flex;align-items:center;gap:10px;margin-bottom:12px}
.section-label::after{content:'';flex:1;height:1px;background:var(--teal-200);max-width:80px}
.section-title{font-family:var(--font-display);font-size:clamp(28px,4vw,42px);font-weight:700;color:var(--dark);margin-bottom:16px}
.section-desc{color:var(--text-muted);font-size:16px;max-width:560px;line-height:1.7}
.section-header{margin-bottom:56px}
.section-header.centered{text-align:center}
.section-header.centered .section-label{justify-content:center}
.section-header.centered .section-label::after{display:none}
.section-header.centered .section-desc{margin:0 auto}
.btn{display:inline-flex;align-items:center;gap:8px;padding:12px 28px;border-radius:50px;font-family:var(--font-body);font-size:14px;font-weight:600;cursor:pointer;border:none;transition:var(--transition);text-decoration:none;white-space:nowrap}
.btn-primary{background:var(--teal-600);color:white}
.btn-primary:hover{background:var(--teal-700);transform:translateY(-2px);box-shadow:0 8px 24px rgba(14,148,136,.3)}
.btn-outline{background:transparent;border:2px solid var(--teal-600);color:var(--teal-600)}
.btn-outline:hover{background:var(--teal-600);color:white;transform:translateY(-2px)}
.btn-ghost{background:rgba(14,148,136,.08);color:var(--teal-700)}
.btn-gold{background:var(--gold);color:white}
.btn-gold:hover{background:#c49842;transform:translateY(-2px)}

/* NAVBAR */
.navbar{position:fixed;top:0;left:0;right:0;z-index:1000;background:rgba(255,255,255,.92);backdrop-filter:blur(20px);border-bottom:1px solid var(--border);transition:var(--transition)}
.navbar.scrolled{box-shadow:0 4px 24px rgba(14,148,136,.12)}
.navbar-inner{display:flex;align-items:center;justify-content:space-between;height:70px;gap:24px}
.navbar-logo{display:flex;align-items:center;gap:14px;flex-shrink:0}
.logo-emblem{width:44px;height:44px;background:linear-gradient(135deg,var(--teal-600),var(--teal-800));border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;color:white;flex-shrink:0}
.logo-text-group{display:flex;flex-direction:column}
.logo-title{font-family:var(--font-display);font-size:16px;font-weight:700;color:var(--teal-800);line-height:1}
.logo-subtitle{font-size:10px;color:var(--text-muted);letter-spacing:1.5px;text-transform:uppercase;font-weight:500}
.navbar-menu{display:flex;align-items:center;list-style:none;gap:2px;flex:1;justify-content:center}
.nav-item{position:relative}
.nav-link{display:flex;align-items:center;gap:6px;padding:8px 14px;border-radius:var(--radius-sm);font-size:13.5px;font-weight:500;color:var(--text-dark);transition:var(--transition);cursor:pointer}
.nav-link:hover,.nav-link.active{color:var(--teal-600);background:var(--teal-50)}
.nav-link .fa-chevron-down{font-size:9px;transition:transform .2s}
.nav-item:hover .fa-chevron-down{transform:rotate(180deg)}
.dropdown-menu{position:absolute;top:calc(100% + 8px);left:50%;transform:translateX(-50%) translateY(-8px);background:white;border-radius:var(--radius-md);box-shadow:var(--shadow-lg);border:1px solid var(--border);min-width:220px;padding:8px;opacity:0;visibility:hidden;transition:all .25s cubic-bezier(.4,0,.2,1);z-index:100}
.nav-item:hover .dropdown-menu{opacity:1;visibility:visible;transform:translateX(-50%) translateY(0)}
.dropdown-item{display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:var(--radius-sm);font-size:13.5px;color:var(--text-dark);transition:var(--transition)}
.dropdown-item:hover{background:var(--teal-50);color:var(--teal-700);padding-left:18px}
.dropdown-item i{width:18px;color:var(--teal-500);font-size:13px}
.navbar-actions{display:flex;align-items:center;gap:10px;flex-shrink:0}
.search-trigger{width:40px;height:40px;border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;background:var(--teal-50);color:var(--teal-600);cursor:pointer;transition:var(--transition);border:none;font-size:15px}
.search-trigger:hover{background:var(--teal-100);transform:scale(1.05)}
.hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;width:32px;padding:4px}
.hamburger span{height:2px;background:var(--text-dark);border-radius:2px;transition:var(--transition)}

/* SEARCH OVERLAY */
.search-overlay{position:fixed;inset:0;z-index:2000;background:rgba(4,47,46,.85);backdrop-filter:blur(8px);display:flex;align-items:flex-start;justify-content:center;padding-top:120px;opacity:0;visibility:hidden;transition:all .3s ease}
.search-overlay.active{opacity:1;visibility:visible}
.search-overlay-inner{width:100%;max-width:720px;padding:0 24px;transform:translateY(-20px);transition:transform .3s ease}
.search-overlay.active .search-overlay-inner{transform:translateY(0)}
.search-box{position:relative;background:white;border-radius:var(--radius-lg);overflow:hidden;box-shadow:0 32px 80px rgba(0,0,0,.3)}
.search-box-input{width:100%;padding:20px 70px 20px 28px;font-size:18px;font-family:var(--font-body);border:none;outline:none;color:var(--text-dark)}
.search-box-btn{position:absolute;right:12px;top:50%;transform:translateY(-50%);width:46px;height:46px;background:var(--teal-600);border:none;border-radius:var(--radius-sm);color:white;font-size:18px;cursor:pointer;display:flex;align-items:center;justify-content:center}
.search-categories{display:flex;gap:10px;margin-top:20px;flex-wrap:wrap}
.search-cat-tag{padding:8px 18px;border-radius:50px;background:rgba(255,255,255,.15);color:white;font-size:13px;font-weight:500;cursor:pointer;transition:var(--transition);border:1px solid rgba(255,255,255,.2)}
.search-cat-tag:hover,.search-cat-tag.active{background:var(--teal-400);border-color:transparent}
.search-close{position:absolute;top:24px;right:24px;width:44px;height:44px;border-radius:50%;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.2);color:white;font-size:18px;cursor:pointer;display:flex;align-items:center;justify-content:center}

/* HERO */
.hero{position:relative;min-height:100vh;display:flex;align-items:center;overflow:hidden;background:var(--teal-950)}
.hero-bg{position:absolute;inset:0;background:url('https://images.unsplash.com/photo-1596422846543-75c6fc197f11?w=1600&q=80') center/cover no-repeat;opacity:.25}
.hero-gradient{position:absolute;inset:0;background:linear-gradient(135deg,rgba(4,47,46,.95) 0%,rgba(14,148,136,.3) 60%,transparent 100%)}
.hero-pattern{position:absolute;inset:0;opacity:.06;background-image:radial-gradient(circle at 2px 2px,var(--teal-300) 1px,transparent 0);background-size:40px 40px}
.hero-content{position:relative;z-index:2;padding:120px 0 80px;max-width:700px}
.hero-badge{display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);color:var(--teal-300);padding:8px 18px;border-radius:50px;font-size:12px;font-weight:600;letter-spacing:2px;text-transform:uppercase;margin-bottom:28px;animation:fadeInUp .6s ease forwards}
.hero-title{font-family:var(--font-display);font-size:clamp(40px,6vw,72px);font-weight:900;color:white;line-height:1.08;margin-bottom:24px;animation:fadeInUp .6s ease .1s both}
.hero-title span{color:var(--teal-300);display:block}
.hero-desc{font-size:18px;color:rgba(255,255,255,.7);line-height:1.7;margin-bottom:40px;animation:fadeInUp .6s ease .2s both}
.hero-actions{display:flex;gap:16px;flex-wrap:wrap;animation:fadeInUp .6s ease .3s both}
.hero-stats{position:absolute;bottom:60px;right:0;z-index:2;display:flex;gap:32px;animation:fadeInUp .6s ease .4s both}
.hero-stat{text-align:center;padding:20px 28px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:var(--radius-md);backdrop-filter:blur(10px)}
.hero-stat-num{font-family:var(--font-display);font-size:32px;font-weight:700;color:var(--teal-300);line-height:1}
.hero-stat-label{font-size:11px;color:rgba(255,255,255,.5);margin-top:6px;letter-spacing:1px}

/* PROFIL */
.profil-section{background:white}
.profil-tabs{display:flex;gap:4px;background:var(--teal-50);padding:6px;border-radius:var(--radius-md);margin-bottom:48px;overflow-x:auto}
.profil-tab{flex:1;min-width:fit-content;display:flex;align-items:center;justify-content:center;gap:8px;padding:12px 20px;border-radius:var(--radius-sm);font-size:14px;font-weight:500;cursor:pointer;transition:var(--transition);color:var(--text-muted);border:none;background:none;white-space:nowrap}
.profil-tab.active{background:white;color:var(--teal-700);box-shadow:var(--shadow-sm);font-weight:600}
.profil-panel{display:none}
.profil-panel.active{display:block;animation:fadeIn .3s ease}
.profil-tentang-grid{display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center}
.profil-image-wrap{position:relative;border-radius:var(--radius-lg);overflow:hidden;aspect-ratio:4/3}
.profil-image-wrap img{width:100%;height:100%;object-fit:cover}
.profil-image-badge{position:absolute;bottom:20px;left:20px;background:var(--teal-700);color:white;padding:10px 18px;border-radius:var(--radius-sm);font-size:13px;font-weight:600}
.profil-text h2{font-size:32px;margin-bottom:20px;color:var(--dark)}
.profil-text p{color:var(--text-muted);line-height:1.8;margin-bottom:16px}
.profil-facts{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:28px}
.profil-fact{padding:16px;background:var(--teal-50);border-radius:var(--radius-sm);border-left:3px solid var(--teal-500)}
.profil-fact-label{font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px}
.profil-fact-value{font-size:15px;font-weight:600;color:var(--teal-800);margin-top:4px}

/* TIMELINE */
.sejarah-timeline{position:relative;max-width:800px;margin:0 auto}
.sejarah-timeline::before{content:'';position:absolute;left:50%;top:0;bottom:0;width:2px;background:linear-gradient(to bottom,var(--teal-200),var(--teal-400),var(--teal-200));transform:translateX(-50%)}
.timeline-item{display:grid;grid-template-columns:1fr 60px 1fr;gap:0;margin-bottom:48px}
.timeline-item:nth-child(odd) .timeline-content{grid-column:1;text-align:right}
.timeline-item:nth-child(odd) .timeline-dot{grid-column:2}
.timeline-item:nth-child(odd) .timeline-spacer{grid-column:3}
.timeline-item:nth-child(even) .timeline-spacer{grid-column:1}
.timeline-item:nth-child(even) .timeline-dot{grid-column:2}
.timeline-item:nth-child(even) .timeline-content{grid-column:3}
.timeline-dot{display:flex;align-items:flex-start;justify-content:center;padding-top:20px}
.timeline-dot-inner{width:16px;height:16px;background:var(--teal-600);border-radius:50%;border:3px solid white;box-shadow:0 0 0 3px var(--teal-200)}
.timeline-content{padding:20px;background:white;border-radius:var(--radius-md);box-shadow:var(--shadow-sm);border:1px solid var(--border)}
.timeline-year{font-family:var(--font-display);font-size:28px;font-weight:700;color:var(--teal-600);margin-bottom:8px}
.timeline-title{font-weight:600;margin-bottom:8px;font-size:15px}
.timeline-desc{font-size:13.5px;color:var(--text-muted);line-height:1.6}

/* VISI MISI */
.visi-misi-grid{display:grid;grid-template-columns:1fr 1fr;gap:32px}
.visi-card{padding:40px;border-radius:var(--radius-lg);position:relative;overflow:hidden}
.visi-card.visi-bg{background:linear-gradient(135deg,var(--teal-700),var(--teal-900));color:white}
.visi-card.misi-bg{background:white;border:2px solid var(--border)}
.visi-card-icon{width:56px;height:56px;border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;font-size:24px;margin-bottom:24px}
.visi-bg .visi-card-icon{background:rgba(255,255,255,.15);color:var(--teal-200)}
.misi-bg .visi-card-icon{background:var(--teal-50);color:var(--teal-600)}
.visi-card h3{font-size:22px;margin-bottom:16px}
.visi-bg h3{color:white}
.misi-bg h3{color:var(--dark)}
.visi-text{font-size:15px;line-height:1.8;font-style:italic}
.visi-bg .visi-text{color:rgba(255,255,255,.85)}
.misi-list{list-style:none}
.misi-list li{display:flex;gap:12px;padding:10px 0;border-bottom:1px solid var(--border);font-size:14px;color:var(--text-dark);line-height:1.6}
.misi-list li:last-child{border:none}
.misi-list li i{color:var(--teal-500);margin-top:4px;flex-shrink:0}

/* PEJABAT */
.pejabat-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:32px;max-width:900px;margin:0 auto}
.pejabat-card{background:white;border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-card);border:1px solid var(--border);transition:var(--transition)}
.pejabat-card:hover{transform:translateY(-6px);box-shadow:var(--shadow-lg)}
.pejabat-photo-placeholder{width:100%;aspect-ratio:3/4;background:linear-gradient(135deg,var(--teal-100),var(--teal-200));display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px}
.pejabat-photo-placeholder i{font-size:64px;color:var(--teal-400)}
.pejabat-info{padding:24px;text-align:center}
.pejabat-jabatan{font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--teal-600);font-weight:600;margin-bottom:8px}
.pejabat-name{font-family:var(--font-display);font-size:22px;margin-bottom:8px;color:var(--dark)}
.pejabat-periode{font-size:13px;color:var(--text-muted)}

/* MENGENAL */
.mengenal-section{background:var(--cream)}
.mengenal-card{display:grid;grid-template-columns:1fr 1fr;min-height:480px;border-radius:var(--radius-xl);overflow:hidden;box-shadow:var(--shadow-lg)}
.mengenal-left{background:linear-gradient(135deg,var(--teal-700),var(--teal-900));padding:56px 48px;display:flex;flex-direction:column;justify-content:space-between;position:relative;overflow:hidden}
.mengenal-left::before{content:'';position:absolute;top:-50%;right:-30%;width:300px;height:300px;background:rgba(255,255,255,.05);border-radius:50%}
.mengenal-left-label{font-size:11px;letter-spacing:3px;text-transform:uppercase;color:var(--teal-200);font-weight:600;margin-bottom:12px}
.mengenal-left-title{font-family:var(--font-display);font-size:32px;color:white;line-height:1.2;margin-bottom:20px}
.mengenal-left-desc{font-size:14px;color:rgba(255,255,255,.7);line-height:1.7}
.smartcity-badge{display:inline-flex;align-items:center;gap:10px;padding:14px 20px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.15);border-radius:var(--radius-sm);color:white;margin-top:24px}
.smartcity-badge-icon{width:36px;height:36px;background:var(--teal-400);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px}
.smartcity-badge-text strong{display:block;font-size:14px}
.smartcity-badge-text span{font-size:12px;opacity:.7}
.mengenal-right{background:white;padding:56px 48px;display:flex;flex-direction:column;justify-content:center}
.mengenal-right-title{font-family:var(--font-display);font-size:36px;margin-bottom:20px;color:var(--dark);line-height:1.2}
.mengenal-right-desc{color:var(--text-muted);line-height:1.8;margin-bottom:32px;font-size:15px}

/* WISATA */
.wisata-section{background:white}
.wisata-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:28px}
.wisata-card{background:white;border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-card);border:1px solid var(--border);transition:var(--transition);cursor:pointer}
.wisata-card:hover{transform:translateY(-8px);box-shadow:var(--shadow-lg)}
.wisata-card-img-wrap{overflow:hidden;position:relative}
.wisata-card-img{width:100%;aspect-ratio:4/3;object-fit:cover;transition:transform .4s ease}
.wisata-card:hover .wisata-card-img{transform:scale(1.05)}
.wisata-card-badge{position:absolute;top:14px;left:14px;background:var(--teal-600);color:white;padding:5px 12px;border-radius:50px;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:1px}
.wisata-card-ticket{position:absolute;bottom:14px;right:14px;background:rgba(255,255,255,.92);color:var(--teal-700);padding:5px 12px;border-radius:50px;font-size:11px;font-weight:600;display:flex;align-items:center;gap:5px}
.wisata-card-body{padding:24px}
.wisata-card-name{font-family:var(--font-display);font-size:20px;margin-bottom:8px;color:var(--dark)}
.wisata-card-location{display:flex;align-items:center;gap:6px;font-size:13px;color:var(--text-muted);margin-bottom:12px}
.wisata-card-desc{font-size:13.5px;color:var(--text-muted);line-height:1.6;margin-bottom:20px;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.wisata-card-footer{display:flex;align-items:center;justify-content:space-between;padding-top:16px;border-top:1px solid var(--border)}
.wisata-rating{display:flex;align-items:center;gap:5px;font-size:13px;font-weight:600;color:#f59e0b}
.wisata-card-price{font-weight:700;color:var(--teal-700);font-size:14px}

/* BERITA */
.berita-section{background:var(--cream)}
.berita-filter{display:flex;gap:8px;margin-bottom:36px;flex-wrap:wrap}
.filter-btn{padding:8px 20px;border-radius:50px;border:2px solid var(--border);background:white;font-size:13.5px;font-weight:500;color:var(--text-muted);cursor:pointer;transition:var(--transition)}
.filter-btn.active,.filter-btn:hover{border-color:var(--teal-500);color:var(--teal-700);background:var(--teal-50)}
.berita-grid{display:grid;grid-template-columns:2fr 1fr;gap:28px}
.berita-featured{background:white;border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-card);border:1px solid var(--border);transition:var(--transition)}
.berita-featured:hover{transform:translateY(-4px);box-shadow:var(--shadow-lg)}
.berita-featured-img{width:100%;aspect-ratio:16/9;object-fit:cover}
.berita-featured-body{padding:28px}
.berita-tag{display:inline-flex;align-items:center;gap:6px;padding:4px 12px;border-radius:50px;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:1px;margin-bottom:12px}
.tag-kecamatan{background:rgba(14,148,136,.1);color:var(--teal-700)}
.tag-desa{background:rgba(212,168,83,.15);color:#9a6e1c}
.berita-featured-title{font-family:var(--font-display);font-size:22px;margin-bottom:12px;color:var(--dark);line-height:1.3}
.berita-featured-desc{font-size:14px;color:var(--text-muted);line-height:1.7;margin-bottom:20px}
.berita-meta{display:flex;align-items:center;gap:16px;font-size:12.5px;color:var(--text-muted)}
.berita-meta-item{display:flex;align-items:center;gap:5px}
.berita-list{display:flex;flex-direction:column;gap:16px}
.berita-item{display:flex;gap:16px;background:white;padding:16px;border-radius:var(--radius-md);box-shadow:var(--shadow-sm);border:1px solid var(--border);transition:var(--transition)}
.berita-item:hover{transform:translateX(4px);box-shadow:var(--shadow-md)}
.berita-item-img{width:80px;height:80px;border-radius:var(--radius-sm);object-fit:cover;flex-shrink:0;background:var(--teal-100)}
.berita-item-body{flex:1;min-width:0}
.berita-item-title{font-weight:600;font-size:14px;color:var(--text-dark);line-height:1.4;margin-bottom:6px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.berita-item-meta{font-size:11.5px;color:var(--text-muted)}

/* PELAYANAN */
.pelayanan-section{background:white}
.pelayanan-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.pelayanan-card{display:flex;flex-direction:column;align-items:center;text-align:center;padding:28px 20px;border-radius:var(--radius-md);border:2px solid var(--border);background:white;transition:var(--transition);cursor:pointer;text-decoration:none}
.pelayanan-card:hover{border-color:var(--teal-400);background:var(--teal-50);transform:translateY(-4px);box-shadow:var(--shadow-md)}
.pelayanan-icon{width:56px;height:56px;border-radius:var(--radius-sm);background:linear-gradient(135deg,var(--teal-100),var(--teal-200));display:flex;align-items:center;justify-content:center;font-size:24px;color:var(--teal-700);margin-bottom:16px;transition:var(--transition)}
.pelayanan-card:hover .pelayanan-icon{background:linear-gradient(135deg,var(--teal-500),var(--teal-700));color:white;transform:scale(1.1)}
.pelayanan-name{font-weight:700;font-size:14px;color:var(--text-dark);margin-bottom:6px}
.pelayanan-desc{font-size:12px;color:var(--text-muted);line-height:1.5}

/* EVENT */
.event-section{background:var(--teal-950)}
.event-section .section-label{color:var(--teal-300)}
.event-section .section-label::after{background:rgba(255,255,255,.15)}
.event-section .section-title{color:white}
.event-section .section-desc{color:rgba(255,255,255,.6)}
.event-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:24px}
.event-card{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:var(--radius-lg);overflow:hidden;transition:var(--transition)}
.event-card:hover{background:rgba(255,255,255,.1);border-color:var(--teal-400);transform:translateY(-6px)}
.event-card-img-wrap{position:relative;overflow:hidden}
.event-card-img{width:100%;aspect-ratio:4/3;object-fit:cover;opacity:.8;transition:transform .4s ease}
.event-card:hover .event-card-img{transform:scale(1.05);opacity:.9}
.event-date-badge{position:absolute;top:14px;left:14px;background:var(--teal-500);color:white;padding:8px 14px;border-radius:var(--radius-sm);text-align:center;font-weight:700}
.event-date-day{font-size:22px;line-height:1}
.event-date-mon{font-size:11px;text-transform:uppercase;letter-spacing:1px}
.event-card-body{padding:20px}
.event-category{font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:1.5px;color:var(--teal-300);margin-bottom:8px}
.event-title{font-family:var(--font-display);font-size:17px;color:white;margin-bottom:12px;line-height:1.3}
.event-info{display:flex;flex-direction:column;gap:6px}
.event-info-item{display:flex;align-items:center;gap:8px;font-size:12.5px;color:rgba(255,255,255,.6)}
.event-info-item i{color:var(--teal-400);width:14px}

/* PENGUMUMAN */
.pengumuman-section{background:var(--cream)}
.pengumuman-grid{display:grid;grid-template-columns:3fr 2fr;gap:40px}
.pengumuman-list{display:flex;flex-direction:column;gap:0}
.pengumuman-item{display:flex;gap:20px;padding:24px;border-radius:var(--radius-md);transition:var(--transition);border-left:3px solid transparent;cursor:pointer}
.pengumuman-item:hover{background:white;border-left-color:var(--teal-500);box-shadow:var(--shadow-sm)}
.pengumuman-priority{width:10px;height:10px;border-radius:50%;flex-shrink:0;margin-top:5px}
.priority-high{background:#ef4444}
.priority-medium{background:var(--gold)}
.priority-low{background:var(--teal-400)}
.pengumuman-num{font-family:var(--font-display);font-size:36px;font-weight:900;color:var(--teal-100);line-height:1;flex-shrink:0;min-width:50px}
.pengumuman-content{flex:1}
.pengumuman-title{font-weight:600;font-size:15px;color:var(--text-dark);margin-bottom:6px;line-height:1.4}
.pengumuman-desc{font-size:13px;color:var(--text-muted);line-height:1.5;margin-bottom:10px}
.pengumuman-footer-meta{display:flex;align-items:center;gap:12px;font-size:12px;color:var(--text-muted)}
.pengumuman-sidebar{position:sticky;top:100px}
.pengumuman-sidebar-card{background:white;border-radius:var(--radius-lg);padding:28px;box-shadow:var(--shadow-card);border:1px solid var(--border);margin-bottom:20px}
.pengumuman-sidebar-title{font-weight:700;font-size:15px;margin-bottom:16px;color:var(--dark);padding-bottom:12px;border-bottom:2px solid var(--border)}

/* STATISTIK */
.statistik-section{background:linear-gradient(135deg,var(--teal-800),var(--teal-900));position:relative;overflow:hidden}
.statistik-section::before{content:'';position:absolute;inset:0;opacity:.05;background-image:radial-gradient(circle at 2px 2px,white 1px,transparent 0);background-size:36px 36px}
.statistik-section .section-title{color:white}
.statistik-section .section-label{color:var(--teal-200)}
.statistik-section .section-label::after{background:rgba(255,255,255,.15)}
.statistik-section .section-desc{color:rgba(255,255,255,.65)}
.statistik-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:24px;margin-bottom:48px}
.statistik-card{background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);border-radius:var(--radius-lg);padding:32px 24px;text-align:center;transition:var(--transition);position:relative;overflow:hidden}
.statistik-card::before{content:'';position:absolute;bottom:0;left:0;right:0;height:3px;background:var(--teal-400);transform:scaleX(0);transition:var(--transition)}
.statistik-card:hover{background:rgba(255,255,255,.12);transform:translateY(-4px)}
.statistik-card:hover::before{transform:scaleX(1)}
.statistik-icon{font-size:28px;color:var(--teal-300);margin-bottom:16px}
.statistik-num{font-family:var(--font-display);font-size:38px;font-weight:900;color:white;line-height:1;margin-bottom:8px}
.statistik-unit{font-size:18px;color:var(--teal-300)}
.statistik-label{font-size:13px;color:rgba(255,255,255,.6);letter-spacing:.5px}
.statistik-charts{display:grid;grid-template-columns:1fr 1fr;gap:28px}
.statistik-chart-card{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:var(--radius-lg);padding:28px}
.chart-title{font-weight:600;color:white;margin-bottom:20px;font-size:15px}
.chart-bar-list{display:flex;flex-direction:column;gap:14px}
.chart-bar-header{display:flex;justify-content:space-between;font-size:13px;color:rgba(255,255,255,.7);margin-bottom:6px}
.chart-bar-track{height:8px;background:rgba(255,255,255,.1);border-radius:50px;overflow:hidden}
.chart-bar-fill{height:100%;border-radius:50px;transition:width 1s ease}

/* FOOTER */
.footer{background:var(--dark);color:rgba(255,255,255,.75);padding:80px 0 0}
.footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:48px;padding-bottom:56px;border-bottom:1px solid rgba(255,255,255,.08)}
.footer-logo{display:flex;align-items:center;gap:12px;margin-bottom:20px}
.footer-logo-emblem{width:44px;height:44px;background:linear-gradient(135deg,var(--teal-500),var(--teal-700));border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;color:white}
.footer-logo-title{font-family:var(--font-display);font-size:18px;font-weight:700;color:white}
.footer-brand-desc{font-size:14px;line-height:1.7;margin-bottom:24px}
.footer-socials{display:flex;gap:10px}
.footer-social{width:38px;height:38px;border-radius:var(--radius-sm);background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.6);font-size:15px;transition:var(--transition)}
.footer-social:hover{background:var(--teal-600);border-color:transparent;color:white;transform:translateY(-2px)}
.footer-col-title{font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:2px;color:white;margin-bottom:20px}
.footer-links{list-style:none;display:flex;flex-direction:column;gap:10px}
.footer-links a{font-size:14px;color:rgba(255,255,255,.6);transition:var(--transition);display:flex;align-items:center;gap:6px}
.footer-links a:hover{color:var(--teal-300);padding-left:4px}
.footer-contact-items{display:flex;flex-direction:column;gap:14px}
.footer-contact-item{display:flex;gap:12px;font-size:13.5px;line-height:1.5}
.footer-contact-item i{color:var(--teal-400);margin-top:2px;flex-shrink:0;width:16px}
.footer-bottom{padding:24px 0;display:flex;align-items:center;justify-content:space-between;font-size:13px;color:rgba(255,255,255,.4)}
.footer-bottom-links{display:flex;gap:20px}
.footer-bottom-links a{color:rgba(255,255,255,.4);transition:var(--transition)}
.footer-bottom-links a:hover{color:var(--teal-300)}

/* MODAL */
.modal-overlay{position:fixed;inset:0;z-index:3000;background:rgba(4,47,46,.7);backdrop-filter:blur(8px);display:flex;align-items:center;justify-content:center;padding:24px;opacity:0;visibility:hidden;transition:all .3s ease}
.modal-overlay.active{opacity:1;visibility:visible}
.modal{background:white;border-radius:var(--radius-xl);width:100%;max-width:720px;max-height:90vh;overflow-y:auto;transform:scale(.95) translateY(20px);transition:transform .3s ease}
.modal-overlay.active .modal{transform:scale(1) translateY(0)}
.modal-img{width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:var(--radius-xl) var(--radius-xl) 0 0}
.modal-body{padding:36px}
.modal-cat{font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--teal-600);font-weight:600;margin-bottom:12px}
.modal-title{font-family:var(--font-display);font-size:28px;color:var(--dark);margin-bottom:16px}
.modal-desc{color:var(--text-muted);line-height:1.8;margin-bottom:28px}
.modal-info-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:28px}
.modal-info-item{padding:16px;background:var(--teal-50);border-radius:var(--radius-sm)}
.modal-info-label{font-size:11px;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);margin-bottom:4px}
.modal-info-value{font-size:15px;font-weight:600;color:var(--teal-800)}
.modal-ticket{background:linear-gradient(135deg,var(--teal-600),var(--teal-800));border-radius:var(--radius-lg);padding:24px;color:white}
.modal-ticket-title{font-weight:700;margin-bottom:16px;font-size:15px}
.modal-ticket-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:20px}
.modal-ticket-type{background:rgba(255,255,255,.1);border-radius:var(--radius-sm);padding:12px}
.modal-ticket-type-name{font-size:12px;opacity:.7}
.modal-ticket-type-price{font-size:18px;font-weight:700;margin-top:4px}
.modal-close{position:absolute;top:20px;right:20px;background:white;border:none;width:40px;height:40px;border-radius:50%;cursor:pointer;font-size:16px;display:flex;align-items:center;justify-content:center}
.modal-wrap{position:relative;width:100%;max-width:720px}

/* SCROLL TOP */
.scroll-top{position:fixed;bottom:32px;right:32px;width:48px;height:48px;background:var(--teal-600);color:white;border:none;border-radius:var(--radius-sm);cursor:pointer;font-size:18px;display:flex;align-items:center;justify-content:center;box-shadow:var(--shadow-md);transition:var(--transition);opacity:0;visibility:hidden;z-index:500}
.scroll-top.visible{opacity:1;visibility:visible}
.scroll-top:hover{background:var(--teal-700);transform:translateY(-3px)}

/* MOBILE MENU */
.mobile-menu{display:none;position:fixed;inset:0;z-index:999;background:rgba(4,47,46,.5);backdrop-filter:blur(4px)}
.mobile-menu.active{display:block}
.mobile-menu-panel{position:absolute;top:0;right:0;bottom:0;width:300px;background:white;padding:80px 24px 24px;overflow-y:auto;transform:translateX(100%);transition:transform .3s cubic-bezier(.4,0,.2,1)}
.mobile-menu.active .mobile-menu-panel{transform:translateX(0)}
.mobile-nav-links{list-style:none}
.mobile-nav-links li a{display:flex;align-items:center;gap:12px;padding:14px 0;border-bottom:1px solid var(--border);font-size:15px;font-weight:500;color:var(--text-dark);transition:var(--transition)}
.mobile-nav-links li a:hover{color:var(--teal-600);padding-left:4px}
.mobile-nav-links li a i{width:20px;color:var(--teal-500)}

@keyframes fadeIn{from{opacity:0}to{opacity:1}}
@keyframes fadeInUp{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:translateY(0)}}
.fade-in-up{opacity:0;transform:translateY(30px);transition:opacity .6s ease,transform .6s ease}
.fade-in-up.visible{opacity:1;transform:translateY(0)}

@media(max-width:1024px){.wisata-grid{grid-template-columns:repeat(2,1fr)}.pelayanan-grid{grid-template-columns:repeat(3,1fr)}.event-grid{grid-template-columns:repeat(2,1fr)}.statistik-grid{grid-template-columns:repeat(2,1fr)}.footer-grid{grid-template-columns:1fr 1fr;gap:32px}}
@media(max-width:768px){.navbar-menu{display:none}.hamburger{display:flex}.hero-stats{display:none}.profil-tentang-grid{grid-template-columns:1fr}.visi-misi-grid{grid-template-columns:1fr}.pejabat-grid{grid-template-columns:1fr}.mengenal-card{grid-template-columns:1fr}.wisata-grid{grid-template-columns:1fr}.berita-grid{grid-template-columns:1fr}.pelayanan-grid{grid-template-columns:repeat(2,1fr)}.event-grid{grid-template-columns:1fr}.statistik-grid{grid-template-columns:repeat(2,1fr)}.statistik-charts{grid-template-columns:1fr}.pengumuman-grid{grid-template-columns:1fr}.footer-grid{grid-template-columns:1fr}.footer-bottom{flex-direction:column;gap:12px;text-align:center}.sejarah-timeline::before{left:30px}.timeline-item{grid-template-columns:60px 1fr}.timeline-item:nth-child(odd) .timeline-content{grid-column:2;text-align:left}.timeline-item:nth-child(odd) .timeline-dot{grid-column:1}.timeline-item:nth-child(odd) .timeline-spacer{display:none}.timeline-item:nth-child(even) .timeline-spacer{display:none}.timeline-item:nth-child(even) .timeline-dot{grid-column:1}.timeline-item:nth-child(even) .timeline-content{grid-column:2}}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
  <div class="container">
    <div class="navbar-inner">
      <a href="#" class="navbar-logo">
        <div class="logo-emblem"><i class="fas fa-landmark"></i></div>
        <div class="logo-text-group">
          <span class="logo-title">Purbalingga</span>
          <span class="logo-subtitle">Portal Informasi</span>
        </div>
      </a>
      <ul class="navbar-menu">
        <li class="nav-item">
          <a href="#profil" class="nav-link"><i class="fas fa-city" style="font-size:12px;"></i> Profil Kota <i class="fas fa-chevron-down"></i></a>
          <div class="dropdown-menu">
            <a href="#profil" class="dropdown-item"><i class="fas fa-info-circle"></i> Tentang Purbalingga</a>
            <a href="#profil" class="dropdown-item"><i class="fas fa-scroll"></i> Sejarah</a>
            <a href="#profil" class="dropdown-item"><i class="fas fa-bullseye"></i> Visi & Misi</a>
            <a href="#profil" class="dropdown-item"><i class="fas fa-user-tie"></i> Profil Pejabat</a>
          </div>
        </li>
        <li class="nav-item"><a href="#mengenal" class="nav-link"><i class="fas fa-map-marked-alt" style="font-size:12px;"></i> Mengenal Purbalingga</a></li>
        <li class="nav-item"><a href="#wisata" class="nav-link"><i class="fas fa-mountain" style="font-size:12px;"></i> Wisata</a></li>
        <li class="nav-item"><a href="#berita" class="nav-link"><i class="fas fa-newspaper" style="font-size:12px;"></i> Berita</a></li>
        <li class="nav-item"><a href="#pelayanan" class="nav-link"><i class="fas fa-hands-helping" style="font-size:12px;"></i> Pelayanan</a></li>
        <li class="nav-item"><a href="#event" class="nav-link"><i class="fas fa-calendar-alt" style="font-size:12px;"></i> Event</a></li>
        <li class="nav-item"><a href="#statistik" class="nav-link"><i class="fas fa-chart-bar" style="font-size:12px;"></i> Statistik</a></li>
      </ul>
      <div class="navbar-actions">
        <button class="search-trigger" id="searchTrigger"><i class="fas fa-search"></i></button>
        <div class="hamburger" id="hamburger"><span></span><span></span><span></span></div>
      </div>
    </div>
  </div>
</nav>

<!-- MOBILE MENU -->
<div class="mobile-menu" id="mobileMenu">
  <div class="mobile-menu-panel">
    <ul class="mobile-nav-links">
      <li><a href="#profil"><i class="fas fa-city"></i> Profil Kota</a></li>
      <li><a href="#mengenal"><i class="fas fa-map-marked-alt"></i> Mengenal Purbalingga</a></li>
      <li><a href="#wisata"><i class="fas fa-mountain"></i> Wisata</a></li>
      <li><a href="#berita"><i class="fas fa-newspaper"></i> Berita</a></li>
      <li><a href="#pelayanan"><i class="fas fa-hands-helping"></i> Pelayanan Publik</a></li>
      <li><a href="#event"><i class="fas fa-calendar-alt"></i> Event & Agenda</a></li>
      <li><a href="#pengumuman"><i class="fas fa-bullhorn"></i> Pengumuman</a></li>
      <li><a href="#statistik"><i class="fas fa-chart-bar"></i> Statistik Kota</a></li>
    </ul>
  </div>
</div>

<!-- SEARCH OVERLAY -->
<div class="search-overlay" id="searchOverlay">
  <button class="search-close" id="searchClose"><i class="fas fa-times"></i></button>
  <div class="search-overlay-inner">
    <div style="color:rgba(255,255,255,.5);font-size:13px;letter-spacing:2px;text-transform:uppercase;margin-bottom:20px;">Cari Informasi Purbalingga</div>
    <div class="search-box">
      <input type="text" class="search-box-input" placeholder="Ketik kata kunci pencarian..." id="searchInput" autocomplete="off">
      <button class="search-box-btn"><i class="fas fa-search"></i></button>
    </div>
    <div class="search-categories">
      <span class="search-cat-tag active" data-cat="semua">Semua</span>
      <span class="search-cat-tag" data-cat="wisata">Wisata</span>
      <span class="search-cat-tag" data-cat="berita">Berita</span>
      <span class="search-cat-tag" data-cat="event">Event</span>
      <span class="search-cat-tag" data-cat="pelayanan">Pelayanan</span>
      <span class="search-cat-tag" data-cat="pengumuman">Pengumuman</span>
    </div>
  </div>
</div>

<!-- HERO -->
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
</section>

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

    <!-- Tab Tentang -->
    <div class="profil-panel active" id="tab-tentang">
      <div class="profil-tentang-grid">
        <div class="profil-image-wrap fade-in-up">
          <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800&q=80" alt="Purbalingga">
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
    </div>

    <!-- Tab Sejarah -->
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
    </div>

    <!-- Tab Visi Misi -->
    <div class="profil-panel" id="tab-visimisi">
      <div class="visi-misi-grid">
        <div class="visi-card visi-bg fade-in-up">
          <div class="visi-card-icon"><i class="fas fa-eye"></i></div>
          <h3>Visi</h3>
          <p class="visi-text">"Purbalingga Yang Semakin Sejahtera, Berkeadilan, Berdikari, Berakhlak Mulia Dan Demokratis"</p>
          <div style="margin-top:32px;padding-top:24px;border-top:1px solid rgba(255,255,255,.15);"><p style="font-size:13px;color:rgba(255,255,255,.6);line-height:1.7;">Visi ini mencerminkan tekad Kabupaten Purbalingga untuk mewujudkan masyarakat yang sejahtera secara materiil dan spiritual, berkeadilan dalam segala aspek kehidupan.</p></div>
        </div>
        <div class="visi-card misi-bg fade-in-up">
          <div class="visi-card-icon"><i class="fas fa-tasks"></i></div>
          <h3>Misi</h3>
          <ul class="misi-list">
            <li><i class="fas fa-check-circle"></i> Menyelenggarakan pemerintahan yang profesional, efisien, efektif, bersih dan demokratis</li>
            <li><i class="fas fa-check-circle"></i> Mendorong kehidupan masyarakat yang berakhlak mulia, berbudaya dan berkepribadian luhur</li>
            <li><i class="fas fa-check-circle"></i> Meningkatkan kualitas sumber daya manusia melalui pendidikan dan kesehatan</li>
            <li><i class="fas fa-check-circle"></i> Mengembangkan perekonomian rakyat dengan mendorong pertumbuhan dan kemandirian ekonomi</li>
            <li><i class="fas fa-check-circle"></i> Membangun dan meningkatkan kualitas infrastruktur sesuai rencana tata ruang wilayah</li>
            <li><i class="fas fa-check-circle"></i> Mewujudkan ketenteraman dan ketertiban masyarakat melalui penegakan peraturan daerah</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Tab Pejabat -->
    <div class="profil-panel" id="tab-pejabat">
      <div class="pejabat-grid">
        <div class="pejabat-card fade-in-up">
          <div class="pejabat-photo-placeholder"><i class="fas fa-user"></i><span style="font-size:12px;color:var(--teal-500);">Foto tidak tersedia</span></div>
          <div class="pejabat-info">
            <div class="pejabat-jabatan">Bupati Purbalingga</div>
            <div class="pejabat-name">Dyah Hayuning Pratiwi</div>
            <div class="pejabat-periode">Periode 2021 – 2026</div>
            <p style="font-size:13px;color:var(--text-muted);margin-top:12px;line-height:1.6;">Bupati Purbalingga periode 2021-2026, berkomitmen mewujudkan Purbalingga yang semakin sejahtera, berkeadilan dan berdikari.</p>
          </div>
        </div>
        <div class="pejabat-card fade-in-up">
          <div class="pejabat-photo-placeholder"><i class="fas fa-user"></i><span style="font-size:12px;color:var(--teal-500);">Foto tidak tersedia</span></div>
          <div class="pejabat-info">
            <div class="pejabat-jabatan">Wakil Bupati Purbalingga</div>
            <div class="pejabat-name">Sudono</div>
            <div class="pejabat-periode">Periode 2021 – 2026</div>
            <p style="font-size:13px;color:var(--text-muted);margin-top:12px;line-height:1.6;">Wakil Bupati Purbalingga periode 2021-2026, mendukung program pembangunan daerah yang berkelanjutan dan inklusif.</p>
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
        <h2 class="mengenal-right-title">Mengenal<br>Purbalingga</h2>
        <p class="mengenal-right-desc">Purbalingga adalah kabupaten yang kaya akan keindahan alam, budaya, dan potensi ekonomi. Terletak di jantung Pulau Jawa, kota ini menawarkan pesona alam pegunungan, budaya Banyumasan yang kental, kuliner khas, serta industri kerajinan tangan yang mendunia.</p>
        <p class="mengenal-right-desc" style="margin-bottom:32px;">Dari Gua Lawa yang eksotis hingga Owabong yang populer, dari kuliner soto kriyik hingga industri bulu mata kelas dunia — semua ada di Purbalingga.</p>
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

<!-- WISATA MODAL -->
<div class="modal-overlay" id="wisataModal">
  <div class="modal-wrap">
    <button class="modal-close" onclick="closeWisataModal()"><i class="fas fa-times"></i></button>
    <div class="modal" id="modalContent"></div>
  </div>
</div>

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

<!-- FOOTER -->
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="footer-logo">
          <div class="footer-logo-emblem"><i class="fas fa-landmark"></i></div>
          <div><div class="footer-logo-title">Purbalingga</div><div style="font-size:11px;color:rgba(255,255,255,.4);letter-spacing:1.5px;text-transform:uppercase;">Portal Informasi</div></div>
        </div>
        <p class="footer-brand-desc">Portal resmi informasi publik Kabupaten Purbalingga. Menyajikan informasi terkini tentang pemerintahan, wisata, berita, dan layanan publik untuk masyarakat.</p>
        <div class="footer-socials">
          <a href="https://www.facebook.com/purbalinggakab" class="footer-social" target="_blank"><i class="fab fa-facebook-f"></i></a>
          <a href="https://twitter.com/purbalinggakab" class="footer-social" target="_blank"><i class="fab fa-twitter"></i></a>
          <a href="https://www.instagram.com/humas.purbalingga" class="footer-social" target="_blank"><i class="fab fa-instagram"></i></a>
          <a href="https://www.youtube.com/@purbalinggakab" class="footer-social" target="_blank"><i class="fab fa-youtube"></i></a>
          <a href="#" class="footer-social"><i class="fab fa-tiktok"></i></a>
        </div>
      </div>
      <div class="footer-col">
        <div class="footer-col-title">Navigasi</div>
        <ul class="footer-links">
          <li><a href="#profil"><i class="fas fa-chevron-right" style="font-size:10px;"></i> Profil Kota</a></li>
          <li><a href="#mengenal"><i class="fas fa-chevron-right" style="font-size:10px;"></i> Mengenal Purbalingga</a></li>
          <li><a href="#wisata"><i class="fas fa-chevron-right" style="font-size:10px;"></i> Wisata</a></li>
          <li><a href="#berita"><i class="fas fa-chevron-right" style="font-size:10px;"></i> Berita</a></li>
          <li><a href="#pelayanan"><i class="fas fa-chevron-right" style="font-size:10px;"></i> Pelayanan Publik</a></li>
          <li><a href="#event"><i class="fas fa-chevron-right" style="font-size:10px;"></i> Event & Agenda</a></li>
          <li><a href="#statistik"><i class="fas fa-chevron-right" style="font-size:10px;"></i> Statistik Kota</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <div class="footer-col-title">Layanan Digital</div>
        <ul class="footer-links">
          <li><a href="https://lpse.purbalinggakab.go.id" target="_blank"><i class="fas fa-chevron-right" style="font-size:10px;"></i> LPSE</a></li>
          <li><a href="https://data.purbalinggakab.go.id" target="_blank"><i class="fas fa-chevron-right" style="font-size:10px;"></i> Open Data</a></li>
          <li><a href="https://ppid.purbalinggakab.go.id" target="_blank"><i class="fas fa-chevron-right" style="font-size:10px;"></i> PPID</a></li>
          <li><a href="https://lapor.go.id" target="_blank"><i class="fas fa-chevron-right" style="font-size:10px;"></i> Lapor Mas Bupati</a></li>
          <li><a href="https://jdih.purbalinggakab.go.id" target="_blank"><i class="fas fa-chevron-right" style="font-size:10px;"></i> JDIH</a></li>
          <li><a href="https://oss.go.id" target="_blank"><i class="fas fa-chevron-right" style="font-size:10px;"></i> OSS Indonesia</a></li>
          <li><a href="#"><i class="fas fa-chevron-right" style="font-size:10px;"></i> Bang Toha</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <div class="footer-col-title">Kontak</div>
        <div class="footer-contact-items">
          <div class="footer-contact-item"><i class="fas fa-map-marker-alt"></i><span>Jl. Let. Jend. S. Parman No.30, Purbalingga, Jawa Tengah 53313</span></div>
          <div class="footer-contact-item"><i class="fas fa-phone"></i><span>(0281) 891022</span></div>
          <div class="footer-contact-item"><i class="fas fa-envelope"></i><span>info@purbalinggakab.go.id</span></div>
          <div class="footer-contact-item"><i class="fas fa-clock"></i><span>Senin – Jumat: 08.00 – 16.00 WIB</span></div>
          <div class="footer-contact-item"><i class="fas fa-globe"></i><span>www.purbalinggakab.go.id</span></div>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <div>© 2025 Pemerintah Kabupaten Purbalingga. Hak cipta dilindungi.</div>
      <div class="footer-bottom-links">
        <a href="#">Kebijakan Privasi</a>
        <a href="#">Syarat & Ketentuan</a>
        <a href="#">Aksesibilitas</a>
        <a href="#">Peta Situs</a>
      </div>
    </div>
  </div>
</footer>

<button class="scroll-top" id="scrollTop"><i class="fas fa-chevron-up"></i></button>

<script>
// Data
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

// Render Wisata
const wisataGrid = document.getElementById('wisataGrid');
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

// Render Pelayanan
const pelayananGrid = document.getElementById('pelayananGrid');
pelayananData.forEach(p => {
  pelayananGrid.innerHTML += `
    <a href="${p.url}" class="pelayanan-card fade-in-up" target="${p.url.startsWith('http') ? '_blank' : '_self'}">
      <div class="pelayanan-icon"><i class="${p.icon}"></i></div>
      <div class="pelayanan-name">${p.nama}</div>
      <div class="pelayanan-desc">${p.deskripsi}</div>
    </a>`;
});

// Navbar scroll
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 50);
});

// Search
document.getElementById('searchTrigger').addEventListener('click', () => {
  document.getElementById('searchOverlay').classList.add('active');
  setTimeout(() => document.getElementById('searchInput').focus(), 300);
});
document.getElementById('searchClose').addEventListener('click', () => document.getElementById('searchOverlay').classList.remove('active'));
document.getElementById('searchOverlay').addEventListener('click', e => { if(e.target === document.getElementById('searchOverlay')) document.getElementById('searchOverlay').classList.remove('active'); });
document.querySelectorAll('.search-cat-tag').forEach(tag => {
  tag.addEventListener('click', () => {
    document.querySelectorAll('.search-cat-tag').forEach(t => t.classList.remove('active'));
    tag.classList.add('active');
  });
});

// Mobile menu
const hamburger = document.getElementById('hamburger');
const mobileMenu = document.getElementById('mobileMenu');
hamburger.addEventListener('click', () => mobileMenu.classList.toggle('active'));
mobileMenu.addEventListener('click', e => { if(e.target === mobileMenu) mobileMenu.classList.remove('active'); });
document.querySelectorAll('.mobile-nav-links a').forEach(link => link.addEventListener('click', () => mobileMenu.classList.remove('active')));

// Profil tabs
document.querySelectorAll('.profil-tab').forEach(tab => {
  tab.addEventListener('click', () => {
    document.querySelectorAll('.profil-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.profil-panel').forEach(p => p.classList.remove('active'));
    tab.classList.add('active');
    const panel = document.getElementById('tab-' + tab.dataset.tab);
    if(panel) { panel.classList.add('active'); panel.querySelectorAll('.fade-in-up').forEach(el => { el.classList.remove('visible'); setTimeout(() => el.classList.add('visible'), 50); }); }
  });
});

// Berita filter
document.querySelectorAll('[data-berita]').forEach(btn => {
  btn.addEventListener('click', () => { document.querySelectorAll('[data-berita]').forEach(b => b.classList.remove('active')); btn.classList.add('active'); });
});

// Wisata modal
function openWisataModal(index) {
  const w = wisataData[index];
  document.getElementById('modalContent').innerHTML = `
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
  document.getElementById('wisataModal').classList.add('active');
  document.body.style.overflow = 'hidden';
}
function closeWisataModal() {
  document.getElementById('wisataModal').classList.remove('active');
  document.body.style.overflow = '';
}
document.getElementById('wisataModal').addEventListener('click', e => { if(e.target === document.getElementById('wisataModal')) closeWisataModal(); });

// Scroll top
const scrollTopBtn = document.getElementById('scrollTop');
window.addEventListener('scroll', () => scrollTopBtn.classList.toggle('visible', window.scrollY > 400));
scrollTopBtn.addEventListener('click', () => window.scrollTo({top:0,behavior:'smooth'}));

// Fade in observer
const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry, i) => {
    if(entry.isIntersecting) { setTimeout(() => entry.target.classList.add('visible'), i * 80); observer.unobserve(entry.target); }
  });
}, {threshold:0.1,rootMargin:'0px 0px -60px 0px'});
document.querySelectorAll('.fade-in-up').forEach(el => observer.observe(el));

// Escape key
document.addEventListener('keydown', e => {
  if(e.key === 'Escape') { document.getElementById('searchOverlay').classList.remove('active'); mobileMenu.classList.remove('active'); }
});

// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', e => {
    const target = document.querySelector(anchor.getAttribute('href'));
    if(target) { e.preventDefault(); window.scrollTo({top:target.offsetTop - 80,behavior:'smooth'}); }
  });
});

// Active nav
const sections = document.querySelectorAll('section[id]');
window.addEventListener('scroll', () => {
  let current = '';
  sections.forEach(s => { if(window.scrollY >= s.offsetTop - 100) current = s.id; });
  document.querySelectorAll('.nav-link').forEach(link => {
    link.classList.toggle('active', link.getAttribute('href') === '#' + current);
  });
});
</script>
</body>
</html>