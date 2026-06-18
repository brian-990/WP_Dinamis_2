# VaultEdge — WordPress Theme

VaultEdge adalah custom WordPress theme bertema **financial services** yang dibangun dari konversi template HTML/CSS/Bootstrap statis menjadi theme WordPress yang sepenuhnya dinamis, modular, dan siap produksi.

Theme ini menggunakan **WordPress Theme Hierarchy**, **Advanced Custom Fields (ACF)**, **Custom Post Types (CPT)**, dan **WordPress Customizer** sehingga seluruh konten — teks, gambar, layout, statistik, hingga menu — dapat diubah langsung dari admin dashboard **tanpa menyentuh kode sama sekali**.

---

## Fitur Utama

- Seluruh konten halaman dapat diedit dari admin dashboard (Customizer + ACF)
- Custom Post Types: Services, Team Members, Testimonials
- WordPress Customizer dengan 15+ section pengaturan
- ACF field groups untuk halaman About, Services, dan Contact
- Navigasi dinamis (Primary + Footer menu)
- Custom logo support via WordPress Site Identity
- Form kontak dengan AJAX (tanpa reload halaman)
- SEO-ready (title tag, meta, open graph)
- Keamanan: nonce validation, sanitasi input, proteksi login
- Optimasi: lazy load, query optimization, asset minification
- Responsif berbasis Bootstrap
- Animasi: WOW.js, CounterUp, Owl Carousel

---

## Tech Stack

| Komponen | Detail |
|---|---|
| CMS | WordPress 6.0+ |
| Bahasa | PHP 7.4+, HTML5, CSS3, JavaScript (jQuery) |
| Framework CSS | Bootstrap 4 |
| Plugin Wajib | Advanced Custom Fields (ACF) Free |
| Animasi | WOW.js, CounterUp, Owl Carousel |
| Font | FontAwesome, Classy Icons, IcoMoon |

---

## Struktur Folder & File

```
vaultedge-theme/
│
├── assets/
│   ├── css/
│   │   ├── style.css           # Stylesheet utama tema
│   │   ├── global.css          # Base styles, reset, tipografi
│   │   ├── components.css      # Komponen reusable (cards, buttons)
│   │   ├── pages.css           # Style khusus per halaman
│   │   ├── utilities.css       # Utility classes & Bootstrap overrides
│   │   ├── responsive.css      # Media queries
│   │   ├── custom-override.css # Override tambahan
│   │   ├── bootstrap.min.css
│   │   ├── font-awesome.min.css
│   │   ├── animate.css
│   │   ├── owl.carousel.min.css
│   │   ├── classy-nav.css
│   │   └── credit-icon.css     # Icon set keuangan
│   ├── js/
│   │   ├── active.js           # Inisialisasi plugin & animasi
│   │   ├── vaultedge.js        # Logic utama tema
│   │   ├── bootstrap/
│   │   │   ├── bootstrap.min.js
│   │   │   └── popper.min.js
│   │   ├── jquery/
│   │   │   └── jquery-2.2.4.min.js
│   │   └── plugins/
│   │       └── plugins.js      # Bundle: WOW, CounterUp, Owl, dll
│   ├── img/
│   │   ├── bg-img/             # Gambar background & konten (1.jpg – 33.jpg)
│   │   └── core-img/           # Logo, favicon, icon UI
│   └── fonts/                  # FontAwesome, Classy, IcoMoon, dll
│
├── inc/
│   ├── setup.php               # Theme support, nav menus, image sizes
│   ├── enqueue.php             # Registrasi & load CSS/JS
│   ├── helpers.php             # Helper functions (logo, ACF fallback, read time)
│   ├── customizer.php          # Semua pengaturan Appearance → Customize
│   ├── cpt.php                 # Custom Post Types: Services, Team, Testimonials
│   ├── acf-fields.php          # ACF field groups (About, Services, Contact page)
│   ├── ajax-contact.php        # Handler form kontak AJAX
│   ├── seo.php                 # Meta tags, Open Graph, SEO output
│   ├── security.php            # Hardening, nonce, proteksi login
│   └── optimization.php        # Query speedup, lazy load, asset optimization
│
├── template-parts/
│   ├── sections/               # Section-section homepage
│   │   ├── hero.php            # Hero utama (judul, stats, gambar)
│   │   ├── trust-bar.php       # Strip scrolling kepercayaan
│   │   ├── services-grid.php   # Grid layanan (dari CPT Services)
│   │   ├── why-us.php          # Kenapa pilih kami
│   │   ├── counters.php        # Angka statistik animasi
│   │   ├── testimonials.php    # Testimonial klien (dari CPT Testimonials)
│   │   └── insights-preview.php # Preview artikel blog terbaru
│   └── components/             # Komponen reusable antar halaman
│       ├── cta-banner.php      # Banner call-to-action
│       ├── newsletter.php      # Form berlangganan newsletter
│       └── sidebar.php         # Sidebar blog
│
├── acf-json/                   # Auto-save ACF field group (Git tracking)
│
├── functions.php               # Entry point tema, load semua inc/
├── header.php                  # HTML head, navbar, mobile menu
├── footer.php                  # Footer kolom, copyright, social
├── front-page.php              # Template homepage (memanggil semua sections)
├── page.php                    # Template halaman default
├── page-about.php              # Template halaman About Us (ACF)
├── page-services.php           # Template halaman Services (ACF)
├── page-contact.php            # Template halaman Contact (ACF + form)
├── page-post.php               # Template halaman daftar blog
├── page-single-post.php        # Template single post blog
├── single.php                  # Fallback single post
├── archive.php                 # Template halaman arsip
├── index.php                   # Fallback utama WordPress
├── search.php                  # Hasil pencarian
├── 404.php                     # Halaman tidak ditemukan
├── style.css                   # Header registrasi tema (WAJIB ada)
└── README.md                   # Dokumentasi ini
```

---

## Instalasi Step by Step

### STEP 1 — Siapkan File ZIP

1. Buka **File Explorer** → navigasi ke folder `Downloads`
2. Klik kanan folder **`vaultedge-theme`**
3. Pilih **"Compress to ZIP file"** (Windows 11) atau **"Send to → Compressed folder"**
4. Pastikan nama hasil ZIP: `vaultedge-theme.zip`

> **Penting:** Struktur di dalam ZIP harus dimulai dari `vaultedge-theme/functions.php`, bukan dari folder luar.

---

### STEP 2 — Siapkan WordPress

**Opsi A — Local (development/testing):**
- Download **LocalWP** dari `localwp.com`
- Install → Create New Site → isi nama site → selesai
- Akses WordPress di browser via URL yang diberikan LocalWP

**Opsi B — Hosting (production):**
- Pastikan WordPress sudah terinstall di hosting
- Akses WP Admin via `namadomain.com/wp-admin`

---

### STEP 3 — Upload Theme

1. Login ke **WordPress Admin** (`/wp-admin`)
2. Sidebar kiri: **Appearance → Themes**
3. Klik **"Add New Theme"** → **"Upload Theme"**
4. Klik **"Choose File"** → pilih `vaultedge-theme.zip`
5. Klik **"Install Now"**
6. Setelah selesai, klik **"Activate"**

---

### STEP 4 — Install Plugin ACF

Theme ini membutuhkan **Advanced Custom Fields (ACF)** untuk field konten di halaman About, Services, dan Contact.

1. Sidebar: **Plugins → Add New Plugin**
2. Search: `Advanced Custom Fields`
3. Pilih yang dari **WPEngine** (bintang 4.9, 2M+ instalasi)
4. Klik **"Install Now"** → **"Activate"**

> ACF versi **Free** sudah mencukupi semua kebutuhan tema ini.

---

### STEP 5 — Buat Halaman Utama

Buat halaman-halaman berikut di **Pages → Add New Page**:

| Judul Halaman | Slug | Page Template |
|---|---|---|
| Home | `home` | *(tidak perlu)* |
| About Us | `about` | **About Us** |
| Services | `services` | **Our Services** |
| Contact | `contact` | **Contact Us** |
| Blog | `blog` | *(tidak perlu)* |

**Cara set Page Template (Gutenberg):**
1. Buka halaman untuk diedit
2. Panel kanan → tab **"Page"**
3. Klik **"Default template"** → pilih template yang sesuai
4. Klik **"Save"**

---

### STEP 6 — Set Homepage

1. Sidebar: **Settings → Reading**
2. Pilih **"A static page"**
3. **Homepage:** pilih halaman `Home`
4. **Posts page:** pilih halaman `Blog`
5. Klik **"Save Changes"**

---

### STEP 7 — Buat Menu Navigasi

1. Sidebar: **Appearance → Menus**
2. Klik **"Create a new menu"** → beri nama `Main Menu`
3. Tambahkan halaman: Home, About Us, Services, Blog, Contact
4. Di **"Menu Settings"** centang **"Primary Navigation"**
5. Klik **"Save Menu"**
6. *(Opsional)* Buat menu kedua → centang **"Footer Navigation"**

---

### STEP 8 — Upload Logo & Favicon

1. Sidebar: **Appearance → Customize → Site Identity**
2. Klik **"Select logo"** → upload logo dari media library
3. Set **"Site Icon"** (favicon)
4. Klik **"Publish"**

---

### STEP 9 — Konfigurasi Customizer

Buka **Appearance → Customize** dan isi semua section berikut:

| Section | Yang Bisa Diubah |
|---|---|
| **Site Identity** | Logo, nama site, favicon |
| **Header Navigation** | Teks & URL tombol navbar kanan |
| **Hero Section** | Badge, judul, paragraf, 2 tombol, 3 statistik, 2 gambar hero, floating card |
| **Trust Bar** | 6 item teks strip scrolling |
| **Why Us Section** | Tag, judul, teks, gambar, badge, 3 check item, tombol CTA |
| **Services Section Header** | Tag, judul, subtext |
| **Testimonials Section Header** | Tag, judul |
| **Insights/Blog Section Header** | Tag, judul, subtext |
| **CTA Banner** | Judul, subtext, teks & URL tombol, background image |
| **Newsletter Section** | Heading, subtext, placeholder, teks tombol |
| **Homepage Counters** | Angka, label, dan suffix tiap counter (4 counter) |
| **Contact Information** | Alamat, telepon, email, jam kerja |
| **Social Media Links** | URL Facebook, Twitter, LinkedIn, Instagram |
| **Footer Settings** | Deskripsi brand, copyright, judul kolom, URL Privacy/Terms/Cookie |
| **Team Section Header** | Tag, judul, deskripsi (section tim di About page) |

Klik **"Publish"** setelah selesai mengisi.

---

### STEP 10 — Tambah Konten via Custom Post Types

Setelah tema aktif, menu baru muncul di sidebar admin:

**Testimonials:**
1. Sidebar → **Testimonials → Add New**
2. Isi kutipan testimoni di editor
3. Panel ACF di bawah editor: isi Nama, Role, upload Foto, beri Rating bintang
4. Klik **"Publish"**

**Services:**
1. Sidebar → **Services → Add New**
2. Isi judul dan deskripsi layanan di editor
3. Panel ACF: isi Icon Class (contoh: `icon-profits`) dan Custom Link URL
4. Upload **Featured Image** untuk layanan tersebut
5. Klik **"Publish"**

**Team Members:**
1. Sidebar → **Team Members → Add New**
2. Isi nama anggota tim sebagai judul
3. Panel ACF: isi Job Title/Role, LinkedIn URL, Twitter URL
4. Upload **Featured Image** (foto profil)
5. Klik **"Publish"**

---

### STEP 11 — Isi Konten Halaman via ACF

Panel ACF muncul di **bawah editor** saat halaman diedit, **hanya jika page template sudah di-set dengan benar** (lihat STEP 5).

**Halaman About Us:**
- Buka **Pages → About Us → Edit**
- Scroll ke bawah → panel **"About Page Content"**
- Isi tab: **Hero Section**, **Who We Are**, **Mission/Vision/Values**
- Klik **"Update"**

**Halaman Services:**
- Buka **Pages → Services → Edit**
- Panel **"Services Page Content"**
- Isi tab: **Hero Section**, **Services Grid**, **Process Steps**, **FAQ**
- Klik **"Update"**

**Halaman Contact:**
- Buka **Pages → Contact → Edit**
- Panel **"Contact Page Content"**
- Isi tab: **Hero Section**, **Form Section**, **Sidebar**
- Klik **"Update"**

---

### STEP 12 — Verifikasi Hasil

Buka website di browser dan cek:

- [ ] Homepage tampil lengkap (hero, services, testimonials, counters, dll)
- [ ] Navbar muncul dengan menu yang benar
- [ ] Logo tampil di header dan footer
- [ ] Halaman About, Services, Contact tampil dengan konten ACF
- [ ] Form kontak bisa dikirim
- [ ] Blog/Insights tampil jika sudah ada post
- [ ] Footer menampilkan info kontak dan social media

---

## Cara Kerja: Admin Dashboard vs File Tema

Pertanyaan umum: *"Apakah perubahan di admin dashboard mengubah file PHP di tema?"*

**Tidak.** File PHP di tema **tidak pernah berubah** ketika kamu edit dari admin dashboard.

```
Admin Dashboard (Customizer / ACF)
           │
           │  menyimpan ke
           ▼
    Database WordPress
    (tabel wp_options / wp_postmeta)
           │
           │  dibaca saat halaman dibuka
           ▼
    File PHP (template) → mengambil nilai dari database
           │
           ▼
    Halaman tampil di browser
```

**Penjelasan:**
- **File PHP** adalah cetakan/template — tidak pernah berubah
- **Database WordPress** adalah tempat penyimpanan semua nilai yang kamu isi di admin
- Setiap kali halaman dibuka, PHP membaca database dan menampilkan nilainya secara real-time

**Contoh konkret:**

File `hero.php` selalu berisi kode ini (tidak berubah):
```php
<h1><?php echo esc_html( ve_option( 've_hero_title' ) ); ?></h1>
```

Ketika kamu ubah judul di Customizer menjadi "Raih Kebebasan Finansial":
- File `hero.php` → **tetap sama**
- Database menyimpan → `ve_hero_title = "Raih Kebebasan Finansial"`
- Saat halaman dibuka → PHP membaca database → tampil "Raih Kebebasan Finansial"

**Keuntungan sistem ini:**

| | Hardcode biasa | Sistem ini (DB-driven) |
|---|---|---|
| Edit konten | Harus buka & edit file PHP | Cukup dari admin dashboard |
| Update tema | Konten bisa hilang | Konten aman di database |
| Backup konten | Harus backup file | Cukup backup database |
| Akses untuk klien | Harus bisa coding | Tidak perlu coding sama sekali |

---

## Troubleshooting

| Masalah | Solusi |
|---|---|
| Theme tidak muncul di daftar | Cek ZIP — pastikan `style.css` ada di root, struktur `vaultedge-theme/style.css` |
| Panel ACF tidak muncul | Pastikan (1) plugin ACF aktif, (2) page template sudah di-set dan di-Save |
| ACF panel tersembunyi | Klik **"Screen Options"** di pojok kanan atas → centang field group yang relevan |
| Halaman blank putih | Aktifkan `WP_DEBUG = true` di `wp-config.php` untuk melihat error |
| Gambar tidak tampil | Upload ulang via media library, lalu set ulang di Customizer/ACF |
| Menu tidak muncul | Pastikan menu sudah di-assign ke lokasi **"Primary Navigation"** |
| Form kontak tidak terkirim | Cek apakah ada plugin konflik dengan AJAX, cek error di browser console |
| Counter tidak beranimasi | Pastikan `plugins.js` ter-load, cek browser console untuk error JS |
| CSS tidak ter-apply | Bersihkan cache browser, atau cek `inc/enqueue.php` |
| Halaman 404 | Pergi ke **Settings → Permalinks** → klik **"Save Changes"** (refresh rewrite rules) |

---

## Referensi Icon untuk Services

Theme menggunakan **Credit Icon Set**. Class icon yang tersedia:

```
icon-profits        icon-money-1        icon-coin
icon-smartphone-1   icon-diamond        icon-piggy-bank
icon-wallet         icon-chart          icon-bank
```

Gunakan class ini di field **"Icon Class"** pada ACF Service atau Customizer Services Grid.

---

## Pengembang

**Brian&Danniel**

---

## Lisensi

Theme ini dibuat untuk keperluan edukasi dan portofolio.
GNU General Public License v2 or later.
