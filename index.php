<?php
$pageTitle = 'Arunika Construction | Konstruksi & Renovasi';
$whatsappNumber = '6281200000000';
$whatsappMessage = rawurlencode('Halo Arunika Construction, saya ingin berkonsultasi tentang proyek.');
$whatsappUrl = "https://wa.me/{$whatsappNumber}?text={$whatsappMessage}";
require __DIR__ . '/includes/header.php';
?>
<main>
    <section id="home" class="relative isolate flex min-h-[680px] items-center overflow-hidden bg-[#101D2C]">
        <img
            src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=2400&q=85"
            alt=""
            fetchpriority="high"
            class="absolute inset-0 -z-20 h-full w-full object-cover object-center"
        >
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#101D2C] via-[#101D2C]/90 to-[#101D2C]/35"></div>
        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-[#101D2C]/55 via-transparent to-[#101D2C]/20"></div>

        <div class="mx-auto grid w-full max-w-7xl gap-12 px-6 py-24 sm:px-10 lg:grid-cols-[1.15fr_0.85fr] lg:items-end lg:px-12 lg:py-32">
            <div class="max-w-3xl">
                <p class="mb-7 flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.24em] text-orange-300 sm:text-sm">
                    <span class="h-px w-10 bg-orange-400"></span>
                    Rancang dengan matang. Bangun dengan yakin.
                </p>
                <h1 class="text-4xl font-semibold leading-[1.12] tracking-tight text-white sm:text-5xl lg:text-7xl">
                    Membangun Masa Depan,
                    <span class="text-orange-300">Dengan Kualitas Terbaik.</span>
                </h1>
                <p class="mt-7 max-w-xl text-base leading-8 text-slate-200 sm:text-lg">
                    Dari pembangunan hingga renovasi, kami membantu mewujudkan ruang yang dirancang dengan cermat dan dibangun untuk bertahan.
                </p>
                <div class="mt-10 flex flex-col gap-3 sm:flex-row">
                    <a href="#projects" class="inline-flex min-h-14 items-center justify-center gap-3 rounded-sm bg-orange-500 px-7 text-sm font-semibold text-white transition duration-300 hover:bg-orange-600">
                        Lihat Proyek Kami
                        <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" class="h-4 w-4">
                            <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                    <a href="#contact" class="inline-flex min-h-14 items-center justify-center rounded-sm border border-white/35 px-7 text-sm font-semibold text-white transition duration-300 hover:border-white hover:bg-white/10">
                        Konsultasi Sekarang
                    </a>
                </div>
            </div>

            <div class="hidden justify-self-end border-l border-white/25 pl-6 lg:block">
                <p class="text-sm font-medium text-white">Satu proses yang terarah</p>
                <p class="mt-2 max-w-xs text-sm leading-6 text-slate-300">
                    Koordinasi yang jelas dari tahap perencanaan hingga serah terima pekerjaan.
                </p>
            </div>
        </div>
        <a href="#about" class="absolute bottom-8 right-8 hidden items-center gap-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-white/70 transition hover:text-white lg:flex">
            Kenali Arunika
            <span class="h-10 w-px bg-white/40"></span>
        </a>
    </section>

    <section id="about" class="scroll-mt-24 bg-white py-24 sm:py-32">
        <div class="mx-auto grid max-w-7xl gap-14 px-6 sm:px-10 lg:grid-cols-2 lg:items-center lg:gap-24 lg:px-12">
            <div class="relative">
                <img
                    src="https://images.unsplash.com/photo-1511818966892-d7d671e672a2?auto=format&fit=crop&w=1200&q=85"
                    alt="Detail arsitektur modern dengan permainan cahaya dan garis yang bersih"
                    loading="lazy"
                    class="aspect-[4/3] w-full object-cover"
                >
                <div class="absolute -bottom-6 -right-3 bg-[#101D2C] px-6 py-5 text-white sm:-right-6 sm:px-8 sm:py-7">
                    <p class="text-xs uppercase tracking-[0.18em] text-orange-300">Arunika Construction</p>
                    <p class="mt-2 text-lg font-medium">Ruang yang berarti.</p>
                </div>
            </div>

            <div class="pt-4 lg:pt-0">
                <p class="mb-5 flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-orange-600">
                    <span class="h-px w-8 bg-orange-500"></span>
                    Tentang Kami
                </p>
                <h2 class="max-w-xl text-3xl font-semibold leading-tight tracking-tight text-[#101D2C] sm:text-4xl">
                    Membangun dengan pertimbangan, bukan sekadar memenuhi ruang.
                </h2>
                <p class="mt-6 leading-7 text-slate-600">
                    Arunika Construction adalah perusahaan konstruksi dan renovasi fiktif yang hadir untuk membantu pemilik rumah maupun bisnis merencanakan ruang yang lebih baik. Kami mengutamakan proses yang rapi, komunikasi terbuka, dan perhatian pada setiap detail pekerjaan.
                </p>
                <p class="mt-4 leading-7 text-slate-600">
                    Setiap kebutuhan dimulai dengan mendengarkan. Dari sana, kami menyusun langkah kerja yang terukur agar keputusan desain, material, dan pelaksanaan berjalan selaras.
                </p>

                <div class="mt-9 grid gap-5 border-t border-slate-200 pt-7 sm:grid-cols-3">
                    <div>
                        <span class="mb-3 block h-1 w-8 bg-orange-500"></span>
                        <h3 class="font-semibold text-[#101D2C]">Kualitas</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-500">Cermat dalam detail dan proses pengerjaan.</p>
                    </div>
                    <div>
                        <span class="mb-3 block h-1 w-8 bg-orange-500"></span>
                        <h3 class="font-semibold text-[#101D2C]">Integritas</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-500">Terbuka dalam komunikasi dan pengambilan keputusan.</p>
                    </div>
                    <div>
                        <span class="mb-3 block h-1 w-8 bg-orange-500"></span>
                        <h3 class="font-semibold text-[#101D2C]">Ketepatan</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-500">Menjaga rencana dan jadwal yang telah disepakati.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="scroll-mt-24 bg-[#F4F6F8] py-24 sm:py-32">
        <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
            <div class="mb-12 flex flex-col justify-between gap-6 md:mb-16 md:flex-row md:items-end">
                <div class="max-w-2xl">
                    <p class="mb-5 flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-orange-600">
                        <span class="h-px w-8 bg-orange-500"></span>
                        Layanan Kami
                    </p>
                    <h2 class="text-3xl font-semibold tracking-tight text-[#101D2C] sm:text-4xl">Solusi konstruksi dari awal hingga akhir.</h2>
                </div>
                <p class="max-w-md leading-7 text-slate-600">
                    Layanan yang fleksibel untuk membantu kebutuhan ruang tinggal, ruang usaha, maupun pengembangan properti.
                </p>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                <article class="group overflow-hidden bg-white transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-900/10">
                    <div class="overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1000&q=85" alt="Struktur bangunan dalam proses konstruksi" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-7 sm:p-8">
                        <span class="text-xs font-semibold uppercase tracking-[0.16em] text-orange-600">01 / Konstruksi</span>
                        <h3 class="mt-4 text-xl font-semibold text-[#101D2C]">Building Construction</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600">Pembangunan hunian dan ruang komersial dengan perencanaan pekerjaan yang terstruktur.</p>
                        <a href="#contact" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-[#101D2C] transition hover:text-orange-600">
                            Diskusikan kebutuhan
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </article>

                <article class="group overflow-hidden bg-white transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-900/10">
                    <div class="overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1000&q=85" alt="Interior hunian modern setelah renovasi" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-7 sm:p-8">
                        <span class="text-xs font-semibold uppercase tracking-[0.16em] text-orange-600">02 / Transformasi</span>
                        <h3 class="mt-4 text-xl font-semibold text-[#101D2C]">Renovation &amp; Remodeling</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600">Pembaruan ruang yang mempertimbangkan fungsi, karakter bangunan, dan kebutuhan penghuninya.</p>
                        <a href="#contact" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-[#101D2C] transition hover:text-orange-600">
                            Diskusikan kebutuhan
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </article>

                <article class="group overflow-hidden bg-white transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-900/10">
                    <div class="overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1000&q=85" alt="Gambar rancangan arsitektur pada meja kerja" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-7 sm:p-8">
                        <span class="text-xs font-semibold uppercase tracking-[0.16em] text-orange-600">03 / Perencanaan</span>
                        <h3 class="mt-4 text-xl font-semibold text-[#101D2C]">Architecture &amp; Design</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600">Perencanaan desain yang menyatukan estetika, fungsi, dan kesiapan untuk diwujudkan.</p>
                        <a href="#contact" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-[#101D2C] transition hover:text-orange-600">
                            Diskusikan kebutuhan
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section id="projects" class="scroll-mt-24 bg-white py-24 sm:py-32">
        <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
            <div class="mb-12 flex flex-col justify-between gap-6 md:mb-16 md:flex-row md:items-end">
                <div class="max-w-2xl">
                    <p class="mb-5 flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-orange-600">
                        <span class="h-px w-8 bg-orange-500"></span>
                        Pilihan Konsep
                    </p>
                    <h2 class="text-3xl font-semibold tracking-tight text-[#101D2C] sm:text-4xl">Ruang dengan karakter dan tujuan.</h2>
                </div>
                <p class="max-w-md leading-7 text-slate-600">
                    Contoh visual berikut adalah konsep fiktif untuk portfolio, bukan proyek atau klien nyata.
                </p>
            </div>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <article class="group">
                    <div class="relative overflow-hidden bg-slate-100">
                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1100&q=85" alt="Konsep rumah kontemporer dengan taman depan" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-105">
                        <span class="absolute left-4 top-4 bg-white/95 px-3 py-2 text-[10px] font-semibold uppercase tracking-[0.14em] text-[#101D2C]">Konsep fiktif</span>
                    </div>
                    <div class="flex items-start justify-between gap-4 border-b border-slate-200 py-5">
                        <div>
                            <h3 class="text-lg font-semibold text-[#101D2C]">Rumah Senja</h3>
                            <p class="mt-1 text-sm text-slate-500">Hunian kontemporer · Lokasi simulasi: Bandung</p>
                        </div>
                        <span aria-hidden="true" class="pt-1 text-xl text-orange-500">↗</span>
                    </div>
                </article>

                <article class="group">
                    <div class="relative overflow-hidden bg-slate-100">
                        <img src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1100&q=85" alt="Konsep interior ruang kerja modern" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-105">
                        <span class="absolute left-4 top-4 bg-white/95 px-3 py-2 text-[10px] font-semibold uppercase tracking-[0.14em] text-[#101D2C]">Konsep fiktif</span>
                    </div>
                    <div class="flex items-start justify-between gap-4 border-b border-slate-200 py-5">
                        <div>
                            <h3 class="text-lg font-semibold text-[#101D2C]">Ruang Karya</h3>
                            <p class="mt-1 text-sm text-slate-500">Renovasi ruang usaha · Lokasi simulasi: Yogyakarta</p>
                        </div>
                        <span aria-hidden="true" class="pt-1 text-xl text-orange-500">↗</span>
                    </div>
                </article>

                <article class="group">
                    <div class="relative overflow-hidden bg-slate-100">
                        <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1100&q=85" alt="Konsep ruang interior dengan material kayu dan warna netral" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-105">
                        <span class="absolute left-4 top-4 bg-white/95 px-3 py-2 text-[10px] font-semibold uppercase tracking-[0.14em] text-[#101D2C]">Konsep fiktif</span>
                    </div>
                    <div class="flex items-start justify-between gap-4 border-b border-slate-200 py-5">
                        <div>
                            <h3 class="text-lg font-semibold text-[#101D2C]">Teras Pagi</h3>
                            <p class="mt-1 text-sm text-slate-500">Desain dan renovasi · Lokasi simulasi: Semarang</p>
                        </div>
                        <span aria-hidden="true" class="pt-1 text-xl text-orange-500">↗</span>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="bg-[#101D2C] py-24 text-white sm:py-28">
        <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
            <div class="max-w-2xl">
                <p class="mb-5 flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-orange-300">
                    <span class="h-px w-8 bg-orange-400"></span>
                    Cara Kami Bekerja
                </p>
                <h2 class="text-3xl font-semibold tracking-tight sm:text-4xl">Fondasi yang baik dimulai dari cara kerja yang tepat.</h2>
            </div>
            <div class="mt-14 grid gap-x-10 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
                <article class="border-t border-white/20 pt-6">
                    <span class="text-sm font-semibold text-orange-300">01</span>
                    <h3 class="mt-4 text-lg font-semibold">Professional Team</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">Tim dengan peran yang jelas dan fokus pada koordinasi di setiap tahap.</p>
                </article>
                <article class="border-t border-white/20 pt-6">
                    <span class="text-sm font-semibold text-orange-300">02</span>
                    <h3 class="mt-4 text-lg font-semibold">Quality Materials</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">Pemilihan material mempertimbangkan fungsi, mutu, dan kebutuhan proyek.</p>
                </article>
                <article class="border-t border-white/20 pt-6">
                    <span class="text-sm font-semibold text-orange-300">03</span>
                    <h3 class="mt-4 text-lg font-semibold">On-Time Delivery</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">Tahapan kerja dan target waktu dibahas dengan jelas sejak awal.</p>
                </article>
                <article class="border-t border-white/20 pt-6">
                    <span class="text-sm font-semibold text-orange-300">04</span>
                    <h3 class="mt-4 text-lg font-semibold">Transparent Communication</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">Perkembangan pekerjaan dan keputusan penting disampaikan secara terbuka.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="contact" class="scroll-mt-24 bg-[#F4F6F8] px-6 py-20 sm:px-10 sm:py-28 lg:px-12">
        <div class="mx-auto flex max-w-7xl flex-col justify-between gap-10 bg-white px-7 py-10 shadow-sm sm:px-12 sm:py-14 lg:flex-row lg:items-center lg:px-16">
            <div class="max-w-2xl">
                <p class="mb-5 flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-orange-600">
                    <span class="h-px w-8 bg-orange-500"></span>
                    Mari Mulai Percakapan
                </p>
                <h2 class="text-3xl font-semibold leading-tight tracking-tight text-[#101D2C] sm:text-4xl">Punya Rencana Membangun Sesuatu?</h2>
                <p class="mt-4 leading-7 text-slate-600">Ceritakan kebutuhan Anda. Kami siap membantu membahas langkah awalnya.</p>
            </div>
            <a href="<?= htmlspecialchars($whatsappUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-14 shrink-0 items-center justify-center gap-3 rounded-sm bg-orange-500 px-7 text-sm font-semibold text-white transition duration-300 hover:bg-orange-600">
                Konsultasi via WhatsApp
                <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" class="h-4 w-4">
                    <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
