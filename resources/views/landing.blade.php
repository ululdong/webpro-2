<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cepu — Sistem Pelaporan Perundungan</title>
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <!-- Custom styles removed: using Bootstrap classes only -->
</head>
<body>

{{-- Navbar --}}
<nav class="navbar navbar-expand-md bg-white sticky-top py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#">
            <div class="d-flex align-items-center justify-content-center rounded-3 bg-primary">
                <i class="bi bi-shield-check text-white"></i>
            </div>
            <span class="fw-bold">Cepu</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto gap-md-3">
                <li class="nav-item"><a class="nav-link" href="#top">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
                <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
            </ul>
            <div class="d-flex gap-2 mt-2 mt-md-0">
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm px-3">Masuk</a>
                <a href="{{ route('laporan.create') }}" class="btn btn-primary btn-sm px-3">
                    <i class="bi bi-flag me-1"></i>Laporkan Sekarang
                </a>
            </div>
        </div>
    </div>
</nav>

{{-- Hero --}}
<section class="hero py-5" id="top">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge bg-primary-subtle text-primary mb-3 px-3 py-2">
                    <i class="bi bi-shield-check me-1"></i>Dipercaya 200+ Sekolah & Universitas
                </span>
                <h1 class="display-5 fw-extrabold mb-3">
                    Berani Bersuara.<br>
                    <span>Tetap Aman.</span>
                </h1>
                <p class="text-muted mb-4">
                    Laporkan perundungan dengan aman melalui pelaporan anonim atau teridentifikasi.
                    Setiap laporan ditangani langsung oleh tim BK yang berpengalaman.
                </p>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <a href="{{ route('laporan.create') }}" class="btn btn-primary px-4 py-2">
                        <i class="bi bi-flag me-2"></i>Laporkan Sekarang
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-primary px-4 py-2">
                        Masuk ke Dasbor
                    </a>
                </div>
                <div class="d-flex gap-4">
                    @foreach([['100%','Anonim'],['24 Jam','Waktu Respons'],['256-bit','Enkripsi']] as $s)
                    <div>
                        <div class="fw-bold">{{ $s[0] }}</div>
                        <div class="text-muted">{{ $s[1] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <div class="rounded-4 p-1">
                    <img src="https://images.unsplash.com/photo-1529390079861-591de354faf5?w=640&h=400&fit=crop"
                         class="img-fluid rounded-4" alt="Siswa aman">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Tentang --}}
<section class="py-5" id="about">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h2 class="fw-bold">Cepu membantu siswa melapor dengan aman</h2>
                <p class="text-muted mb-4">
                    Platform ini dirancang untuk menjaga privasi, memudahkan pelaporan, dan memungkinkan tim BK menangani kasus dengan cepat.
                </p>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <i class="bi bi-check-circle-fill text-primary me-2"></i>
                        Pilihan pelaporan anonim atau teridentifikasi.
                    </li>
                    <li class="mb-3">
                        <i class="bi bi-check-circle-fill text-primary me-2"></i>
                        Tinjauan cepat oleh konselor BK profesional.
                    </li>
                    <li class="mb-3">
                        <i class="bi bi-check-circle-fill text-primary me-2"></i>
                        Enkripsi dan data yang disimpan dengan aman.
                    </li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="rounded-4 p-1 bg-primary-subtle">
                    <div class="rounded-4 bg-white p-4">
                        <h5 class="fw-semibold">Mengapa Cepu?</h5>
                        <p class="text-muted mb-0">
                            Kami memberikan ruang aman untuk siswa melapor tanpa rasa takut, dengan proses yang transparan dan dukungan profesional.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Stats --}}
<section class="stat-bar py-4">
    <div class="container">
        <div class="row text-center text-white g-3">
            @foreach([['3.842','Total Laporan Dikirim'],['1.247','Kasus Berhasil Diselesaikan'],['89','Konselor BK Aktif']] as $s)
            <div class="col-4">
                <div class="fs-3 fw-bold">{{ $s[0] }}</div>
                <div>{{ $s[1] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Fitur --}}
<section class="py-5 bg-light" id="fitur">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Semua yang Anda butuhkan untuk melapor dengan aman</h2>
            <p class="text-muted">Dirancang dengan keselamatan dan privasi Anda sebagai prioritas utama</p>
        </div>
        <div class="row g-4">
            @foreach([
                ['bi-lock','Pelaporan Anonim','Laporkan tanpa mengungkapkan identitas. Nol data pribadi dikumpulkan.'],
                ['bi-upload','Unggah Bukti Aman','Lampirkan foto, video, dan dokumen untuk mendukung laporan Anda.'],
                ['bi-graph-up','Pelacakan Kasus','Pantau kasus Anda secara real-time dengan pembaruan status terperinci.'],
                ['bi-book','Dukungan Konselor BK','Konselor BK profesional ditugaskan untuk setiap kasus.'],
                ['bi-bell','Notifikasi Real-Time','Pembaruan instan tentang perkembangan kasus Anda.'],
                ['bi-shield-check','Perlindungan Privasi','Enkripsi tingkat bank menjaga data Anda sepenuhnya aman.'],
            ] as $f)
            <div class="col-md-6 col-lg-4">
                <div class="feature-card bg-white p-4">
                    <div class="d-flex align-items-center justify-content-center rounded-3 mb-3 bg-primary-subtle text-primary">
                        <i class="bi {{ $f[0] }} fs-5"></i>
                    </div>
                    <h6 class="fw-semibold mb-2">{{ $f[1] }}</h6>
                    <p class="text-muted mb-0">{{ $f[2] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Cara Kerja --}}
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Cara Kerjanya</h2>
            <p class="text-muted">Empat langkah mudah untuk mendapatkan bantuan</p>
        </div>
        <div class="row g-4 text-center">
            @foreach([
                ['01','bi-file-earmark-text','Kirim Laporan','Isi detail insiden secara anonim atau dengan informasi Anda.'],
                ['02','bi-search','Tinjauan BK','Tim BK meninjau laporan dalam 24 jam dan menugaskan konselor.'],
                ['03','bi-people','Investigasi','Konselor BK melakukan investigasi menyeluruh dan rahasia.'],
                ['04','bi-check-circle','Penyelesaian','Tindakan tepat diambil dan Anda menerima pembaruan akhir.'],
            ] as $step)
            <div class="col-6 col-md-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 mx-auto mb-3 bg-primary-subtle text-primary">
                    <i class="bi {{ $step[1] }} fs-4"></i>
                </div>
                <div class="fw-bold mb-1">LANGKAH {{ $step[0] }}</div>
                <h6 class="fw-semibold mb-2">{{ $step[2] }}</h6>
                <p class="text-muted">{{ $step[3] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- FAQ --}}
<section class="py-5 bg-light" id="faq">
    <div class="container">
        <h2 class="fw-bold text-center mb-5">Pertanyaan yang Sering Diajukan</h2>
        <div class="accordion" id="faqAccordion">
            @foreach([
                ['Apakah laporan saya benar-benar anonim?','Ya. Saat Anda memilih pelaporan anonim, kami tidak mengumpulkan atau menyimpan informasi identitas apapun. Bahkan konselor BK pun tidak dapat melacak laporan kembali ke Anda.'],
                ['Berapa lama investigasi berlangsung?','Tinjauan awal membutuhkan 1–2 hari kerja. Investigasi penuh biasanya 5–10 hari kerja tergantung kompleksitasnya.'],
                ['Apa yang terjadi setelah saya mengirimkan laporan?','Laporan Anda ditinjau oleh tim BK. Dalam 24 jam, seorang konselor ditugaskan dan status kasus diperbarui.'],
                ['Bisakah saya melaporkan atas nama orang lain?','Ya. Pilih "Siswa Lain" atau "Beberapa Korban" di bagian korban saat mengisi formulir.'],
                ['Apakah orang yang saya laporkan akan diberitahu?','Subjek tidak diberitahu selama fase investigasi awal. Proses yang adil diikuti untuk semua pihak.'],
            ] as $i => $faq)
            <div class="faq-item mb-2">
                <button class="btn w-100 text-start d-flex justify-content-between align-items-center p-4 fw-semibold"
                        data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}">
                    {{ $faq[0] }}
                    <i class="bi bi-chevron-down ms-2 flex-shrink-0"></i>
                </button>
                <div id="faq{{ $i }}" class="collapse" data-bs-parent="#faqAccordion">
                    <div class="px-4 pb-4 text-muted">{{ $faq[1] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-5" id="kontak">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-6">
                <h3 class="fw-bold mb-3">Kontak Kami</h3>
                <p class="text-muted mb-3">
                    Jika Anda membutuhkan bantuan langsung atau ingin menanyakan status laporan, tim Cepu siap membantu.
                </p>
                <p class="mb-1"><i class="bi bi-envelope-fill me-2 text-primary"></i>support@cepu.test</p>
                <p class="mb-0"><i class="bi bi-telephone-fill me-2 text-primary"></i>0812-0000-0000</p>
            </div>
            <div class="col-md-6">
                <div class="bg-primary-subtle rounded-4 p-4">
                    <h5 class="fw-semibold">Ingin melapor sekarang?</h5>
                    <p class="text-muted mb-3">Gunakan tombol di bawah untuk langsung menuju formulir pelaporan.</p>
                    <a href="{{ route('laporan.create') }}" class="btn btn-primary px-4 py-2">
                        <i class="bi bi-flag me-2"></i>Laporkan Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Footer --}}
<section class="py-5">
    <div class="container text-center text-white">
        <h2 class="fw-bold mb-3">Siap untuk bersuara?</h2>
        <p class="mb-4">
            Keselamatan Anda penting. Kirimkan laporan hari ini.
        </p>
        <div class="d-flex flex-wrap gap-2 justify-content-center">
            <a href="{{ route('laporan.create') }}" class="btn btn-light px-4 py-2 fw-semibold">
                <i class="bi bi-flag me-2"></i>Laporkan Sekarang
            </a>
            <a href="{{ route('login') }}" class="btn px-4 py-2 fw-semibold">
                Masuk ke Dasbor
            </a>
        </div>
    </div>
</section>

{{-- Footer --}}
<footer class="py-5 bg-dark text-white">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="d-flex align-items-center justify-content-center rounded-3 bg-primary">
                        <i class="bi bi-shield-check text-white"></i>
                    </div>
                    <span class="fw-bold text-white">Cepu</span>
                </div>
                <p>Memberdayakan siswa untuk berani bersuara melawan perundungan.</p>
            </div>
           
        </div>
        <div class="border-top pt-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <span>© 2026 Cepu. Hak cipta dilindungi.</span>
            <!-- <div class="d-flex gap-3">
                <a href="#">Privasi</a>
                <a href="#">Syarat</a>
                <a href="#">Cookie</a>
            </div> -->
        </div>
    </div>
</footer>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>