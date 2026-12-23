<footer class="bg-light-primary text-light-on-primary border-t border-light-outline-variant">
    <div class="container-page py-12 grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
        <div class="md:col-span-5 flex flex-col gap-gutter-md">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded bg-light-secondary text-light-on-secondary flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.75"/>
                        <ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(-24 12 12)" stroke="currentColor" stroke-width="1.75"/>
                    </svg>
                </div>
                <span class="font-headline text-title-md text-light-on-primary">Institut Teknologi Alam Semesta 3</span>
            </div>
            <p class="font-body text-body-sm text-light-primary-container max-w-sm">
                Jl. Observatorium Raya No. 88, Kawasan Sains Terpadu, Bandung 40132, Jawa Barat, Indonesia.
            </p>
            <div class="flex flex-col gap-gutter-xs font-body text-body-sm text-light-primary-container">
                <span>Telepon: (022) 555-0388</span>
                <span>Email: humas@itas3.ac.id</span>
            </div>
        </div>

        <div class="md:col-span-3 flex flex-col gap-gutter-sm">
            <h3 class="font-headline text-title-md text-light-on-primary">Tautan Cepat</h3>
            <ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-light-primary-container">
                <li><a href="{{ route('home') }}" class="hover:text-light-on-primary transition-colors duration-state-change">Beranda</a></li>
                <li><a href="{{ route('research.index') }}" class="hover:text-light-on-primary transition-colors duration-state-change">Riset &amp; Publikasi</a></li>
                <li><a href="{{ route('posts.index') }}" class="hover:text-light-on-primary transition-colors duration-state-change">Berita &amp; Pengumuman</a></li>
                <li><a href="{{ route('programs.index') }}" class="hover:text-light-on-primary transition-colors duration-state-change">Program Studi</a></li>
            </ul>
        </div>

        <div class="md:col-span-4 flex flex-col gap-gutter-sm">
            <h3 class="font-headline text-title-md text-light-on-primary">Layanan Portal</h3>
            <ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-light-primary-container">
                <li><a href="{{ route('research.index', ['tab' => 'peneliti']) }}" class="hover:text-light-on-primary transition-colors duration-state-change">Direktori Peneliti &amp; Dosen</a></li>
                <li><a href="{{ route('facilities.index') }}" class="hover:text-light-on-primary transition-colors duration-state-change">Fasilitas Laboratorium</a></li>
                <li><a href="{{ Route::has('login') ? route('login') : '#' }}" class="hover:text-light-on-primary transition-colors duration-state-change">Portal Admin Akademik</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-light-on-primary/15">
        <div class="container-page py-gutter-md flex flex-col sm:flex-row items-center justify-between gap-gutter-sm font-body text-body-sm text-light-primary-container">
            <span>© {{ date('Y') }} Institut Teknologi Alam Semesta 3. Hak cipta dilindungi undang-undang.</span>
            <span>Lembaga Penelitian dan Pengabdian kepada Masyarakat</span>
        </div>
    </div>
</footer>
