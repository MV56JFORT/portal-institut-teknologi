<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Post;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL', 'admin@itn.ac.id');
        $adminPassword = env('ADMIN_PASSWORD', 'password');

        $admin = User::query()->updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Administrator ITN',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $editor = User::query()->updateOrCreate(
            ['email' => 'editor@itn.ac.id'],
            [
                'name' => 'Editor ITN',
                'password' => Hash::make('password'),
                'role' => 'editor',
                'email_verified_at' => now(),
            ]
        );

        $posts = [
            [
                'title' => 'ITN Resmikan Pusat Riset Komputasi Cerdas dan Kuantum',
                'category' => 'berita',
                'excerpt' => 'Pusat riset baru ini menjadi wadah kolaborasi dosen dan mahasiswa dalam pengembangan komputasi cerdas serta simulasi kuantum.',
                'content' => "Institut Teknologi Nusantara (ITN) resmi meresmikan Pusat Riset Komputasi Cerdas dan Kuantum sebagai langkah strategis memperkuat ekosistem inovasi kampus. Fasilitas ini dilengkapi klaster komputasi performa tinggi dan lingkungan simulasi untuk penelitian kecerdasan buatan.\n\nRektor ITN menyampaikan bahwa pusat riset ini akan menjadi ruang kolaborasi lintas program studi, sekaligus membuka peluang kemitraan dengan industri dan lembaga riset nasional. Mahasiswa pascasarjana dan sarjana dapat terlibat dalam proyek riset berbasis masalah nyata di masyarakat.\n\nMelalui pusat riset ini, ITN menargetkan peningkatan jumlah publikasi ilmiah bereputasi serta lahirnya produk inovasi yang berdampak bagi pembangunan daerah dan nasional.",
                'thumbnail' => null,
                'published_at' => now()->subDays(5),
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Tim Mahasiswa ITN Raih Juara Inovasi Teknologi Energi Bersih',
                'category' => 'berita',
                'excerpt' => 'Tim mahasiswa berhasil mengembangkan purwarupa sistem monitoring mikrogrid berbasis IoT untuk optimalisasi energi terbarukan.',
                'content' => "Tim mahasiswa Institut Teknologi Nusantara berhasil meraih juara pada ajang Inovasi Teknologi Energi Bersih tingkat nasional. Tim ini menghadirkan purwarupa sistem monitoring mikrogrid berbasis Internet of Things (IoT) yang mampu memantau produksi dan konsumsi energi secara real-time.\n\nInovasi tersebut dikembangkan melalui bimbingan dosen Program Studi Teknik Elektro dan Teknologi Rekayasa IoT. Sistem ini dinilai memiliki potensi implementasi di kawasan kampus dan desa mandiri energi.\n\nPrestasi ini menjadi bukti komitmen ITN dalam mendorong mahasiswa menghasilkan karya teknologi yang relevan dengan kebutuhan transisi energi berkelanjutan.",
                'thumbnail' => null,
                'published_at' => now()->subDays(12),
                'user_id' => $editor->id,
            ],
            [
                'title' => 'ITN Jalin Kerja Sama Riset dengan Industri Dirgantara Nasional',
                'category' => 'berita',
                'excerpt' => 'Kolaborasi ini berfokus pada pengembangan sistem telemetri dan analitik data untuk mendukung teknologi satelit nano.',
                'content' => "Institut Teknologi Nusantara menandatangani nota kesepahaman kerja sama riset dengan salah satu mitra industri dirgantara nasional. Ruang lingkup kerja sama mencakup pengembangan sistem telemetri, analitik data penerbangan, dan pemanfaatan kecerdasan buatan untuk pemantauan kondisi wahana.\n\nKerja sama ini juga membuka kesempatan magang riset bagi mahasiswa serta pelatihan bersama bagi dosen dan insinyur industri. Kedua pihak berkomitmen menghasilkan publikasi bersama dan purwarupa teknologi yang siap diuji lebih lanjut.\n\nMelalui kemitraan ini, ITN memperkuat perannya sebagai kampus teknologi yang berorientasi pada kebutuhan strategis nasional.",
                'thumbnail' => null,
                'published_at' => now()->subDays(20),
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Pengumuman Pendaftaran Hibah Penelitian Internal Tahun 2026',
                'category' => 'pengumuman',
                'excerpt' => 'LPPM ITN membuka pendaftaran hibah penelitian internal bagi dosen tetap. Proposal diterima hingga 30 Januari 2026.',
                'content' => "Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM) Institut Teknologi Nusantara membuka pendaftaran Hibah Penelitian Internal Tahun 2026. Program ini ditujukan bagi dosen tetap untuk mendukung kegiatan penelitian dasar, terapan, maupun pengembangan.\n\nKetentuan umum:\n1. Pengusul merupakan dosen tetap ITN.\n2. Proposal diunggah melalui sistem LPPM paling lambat 30 Januari 2026 pukul 16.00 WITA.\n3. Penelitian dilaksanakan selama satu semester dengan luaran minimal draft publikasi.\n\nInformasi lebih lanjut dapat menghubungi sekretariat LPPM pada jam kerja.",
                'thumbnail' => null,
                'published_at' => now()->subDays(2),
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Pengumuman Jadwal Ujian Tengah Semester Genap 2025/2026',
                'category' => 'pengumuman',
                'excerpt' => 'Ujian Tengah Semester Genap akan dilaksanakan pada 9–13 Maret 2026. Mahasiswa diminta memeriksa jadwal di portal akademik.',
                'content' => "Biro Akademik Institut Teknologi Nusantara menyampaikan jadwal pelaksanaan Ujian Tengah Semester (UTS) Genap Tahun Akademik 2025/2026 yang akan berlangsung pada tanggal 9–13 Maret 2026.\n\nMahasiswa diwajibkan:\n1. Memeriksa jadwal dan ruang ujian melalui portal akademik.\n2. Melunasi kewajiban administrasi sesuai ketentuan.\n3. Hadir 15 menit sebelum ujian dimulai dengan membawa kartu identitas mahasiswa.\n\nPerubahan jadwal, jika ada, akan diumumkan melalui laman resmi kampus.",
                'thumbnail' => null,
                'published_at' => now()->subDays(8),
                'user_id' => $editor->id,
            ],
            [
                'title' => 'Pengumuman Pemeliharaan Sistem Informasi Akademik',
                'category' => 'pengumuman',
                'excerpt' => 'Layanan SIAKAD akan mengalami pemeliharaan pada Sabtu, 28 Februari 2026 pukul 22.00–02.00 WITA.',
                'content' => "Direktorat Teknologi Informasi ITN akan melakukan pemeliharaan sistem informasi akademik (SIAKAD) untuk peningkatan keamanan dan performa layanan.\n\nPemeliharaan akan dilaksanakan pada:\nHari/Tanggal: Sabtu, 28 Februari 2026\nWaktu: 22.00–02.00 WITA\n\nSelama proses tersebut, layanan SIAKAD tidak dapat diakses sementara. Mohon maaf atas ketidaknyamanan ini dan terima kasih atas pengertiannya.",
                'thumbnail' => null,
                'published_at' => now()->subDays(1),
                'user_id' => $admin->id,
            ],
        ];

        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                array_merge($post, ['slug' => Str::slug($post['title'])])
            );
        }

        $programs = [
            [
                'name' => 'S1 Teknik Informatika',
                'degree' => 'S1',
                'description' => 'Program studi yang mempersiapkan lulusan dalam bidang rekayasa perangkat lunak, kecerdasan buatan, komputasi awan, dan keamanan siber dengan fondasi riset yang kuat.',
                'accreditation' => 'Baik Sekali',
            ],
            [
                'name' => 'S1 Teknik Elektro',
                'degree' => 'S1',
                'description' => 'Program studi yang berfokus pada sistem tenaga, elektronika, kendali cerdas, dan teknologi energi terbarukan untuk mendukung kebutuhan industri dan masyarakat.',
                'accreditation' => 'B',
            ],
            [
                'name' => 'S1 Sistem Informasi',
                'degree' => 'S1',
                'description' => 'Program studi yang mengintegrasikan teknologi informasi dan proses bisnis untuk menghasilkan solusi digital, tata kelola TI, dan analitik data organisasi.',
                'accreditation' => 'Baik',
            ],
            [
                'name' => 'D4 Teknologi Rekayasa Internet of Things',
                'degree' => 'D4',
                'description' => 'Program vokasi terapan yang menekankan perancangan perangkat IoT, sistem tertanam, jaringan sensor, dan otomasi industri berbasis kebutuhan nyata.',
                'accreditation' => 'Baik',
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::query()->updateOrCreate(
                ['slug' => Str::slug($program['name'])],
                array_merge($program, ['slug' => Str::slug($program['name'])])
            );
        }

        $facilities = [
            [
                'name' => 'Laboratorium Komputasi Cerdas',
                'description' => 'Laboratorium dengan klaster GPU untuk riset kecerdasan buatan, pengolahan citra, dan pemodelan data berskala besar.',
                'image' => null,
            ],
            [
                'name' => 'Laboratorium Internet of Things',
                'description' => 'Ruang praktik dan riset perangkat tertanam, sensor, aktuator, serta prototyping sistem IoT untuk berbagai sektor.',
                'image' => null,
            ],
            [
                'name' => 'Perpustakaan Digital dan Ruang Kolaborasi',
                'description' => 'Fasilitas literasi akademik dengan akses jurnal ilmiah, repositori tugas akhir, dan ruang diskusi kolaboratif mahasiswa-dosen.',
                'image' => null,
            ],
            [
                'name' => 'Studio Inovasi dan Inkubator Teknologi',
                'description' => 'Ruang pengembangan produk inovasi mahasiswa dan dosen, dilengkapi fasilitas presentasi, co-working, dan pendampingan startup.',
                'image' => null,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::query()->updateOrCreate(
                ['name' => $facility['name']],
                $facility
            );
        }

        $researchersData = [
            [
                'name' => 'Dr. Andi Pratama, S.Kom., M.T.',
                'nidn' => '0412058801',
                'expertise' => 'Kecerdasan Buatan, Visi Komputer',
                'email' => 'andi.pratama@itn.ac.id',
                'photo' => null,
                'bio' => 'Dosen dan peneliti bidang kecerdasan buatan dengan fokus pada visi komputer dan pembelajaran mendalam untuk aplikasi industri.',
            ],
            [
                'name' => 'Dr. Siti Rahmawati, S.T., M.Eng.',
                'nidn' => '0423098902',
                'expertise' => 'Internet of Things, Sistem Tertanam',
                'email' => 'siti.rahmawati@itn.ac.id',
                'photo' => null,
                'bio' => 'Peneliti sistem tertanam dan IoT untuk pemantauan lingkungan, pertanian presisi, dan kota cerdas.',
            ],
            [
                'name' => 'Prof. Budi Santoso, S.T., M.Sc., Ph.D.',
                'nidn' => '0401077603',
                'expertise' => 'Energi Terbarukan, Sistem Kendali',
                'email' => 'budi.santoso@itn.ac.id',
                'photo' => null,
                'bio' => 'Guru besar bidang energi terbarukan yang aktif meneliti mikrogrid, kendali inverter, dan integrasi energi surya.',
            ],
            [
                'name' => 'Rina Kurnia Dewi, S.Kom., M.Kom.',
                'nidn' => '0415129004',
                'expertise' => 'Sains Data, Analitik Prediktif',
                'email' => 'rina.kurnia@itn.ac.id',
                'photo' => null,
                'bio' => 'Dosen sains data dengan minat riset pada analitik prediktif, pemodelan statistik, dan visualisasi data.',
            ],
            [
                'name' => 'Dr. Muhammad Fajar, S.Si., M.Cs.',
                'nidn' => '0408118705',
                'expertise' => 'Keamanan Siber, Kriptografi',
                'email' => 'muhammad.fajar@itn.ac.id',
                'photo' => null,
                'bio' => 'Peneliti keamanan informasi yang berfokus pada kriptografi terapan, keamanan jaringan, dan privasi data.',
            ],
        ];

        $researchers = collect();
        foreach ($researchersData as $data) {
            $researchers->push(Researcher::query()->updateOrCreate(
                ['nidn' => $data['nidn']],
                $data
            ));
        }

        $publicationsData = [
            ['researcher' => 0, 'title' => 'Model Deteksi Dini Penyakit Tanaman Padi Menggunakan Convolutional Neural Network', 'type' => 'jurnal', 'journal_name' => 'Jurnal Teknologi dan Sistem Komputer', 'year' => 2026, 'doi_url' => 'https://doi.org/10.14710/jtsiskom.2026.001', 'abstract' => 'Penelitian ini mengembangkan model deteksi dini penyakit tanaman padi berbasis citra daun menggunakan convolutional neural network. Dataset dikumpulkan dari lahan pertanian lokal dan diproses dengan teknik augmentasi untuk meningkatkan generalisasi model. Hasil pengujian menunjukkan akurasi klasifikasi yang tinggi sehingga berpotensi membantu petani melakukan penanganan lebih cepat.'],
            ['researcher' => 0, 'title' => 'Penerapan Vision Transformer untuk Klasifikasi Citra Satelit Wilayah Pesisir', 'type' => 'prosiding', 'journal_name' => 'Prosiding Seminar Nasional Informatika', 'year' => 2025, 'doi_url' => 'https://doi.org/10.1109/senaski.2025.002', 'abstract' => 'Makalah ini membahas penerapan vision transformer untuk klasifikasi citra satelit wilayah pesisir. Pendekatan yang diusulkan dibandingkan dengan metode CNN konvensional pada beberapa skenario resolusi citra. Evaluasi menunjukkan peningkatan performa pada kelas objek dengan variasi tekstur tinggi.'],
            ['researcher' => 0, 'title' => 'Sistem Monitoring Kualitas Udara Cerdas Berbasis Edge AI', 'type' => 'jurnal', 'journal_name' => 'Jurnal RESTI (Rekayasa Sistem dan Teknologi Informasi)', 'year' => 2024, 'doi_url' => 'https://doi.org/10.29207/resti.v8i2.2024.003', 'abstract' => 'Studi ini merancang sistem monitoring kualitas udara cerdas yang memanfaatkan edge AI untuk memproses data sensor secara lokal. Sistem mampu mengklasifikasikan kondisi udara dan memberikan peringatan dini kepada pengguna. Implementasi edge computing menurunkan latensi dan ketergantungan pada koneksi cloud.'],
            ['researcher' => 1, 'title' => 'Rancang Bangun Sistem Irigasi Presisi Berbasis Jaringan Sensor Nirkabel', 'type' => 'jurnal', 'journal_name' => 'Jurnal Teknologi Informasi dan Ilmu Komputer (JTIIK)', 'year' => 2026, 'doi_url' => 'https://doi.org/10.25126/jtiik.2026.004', 'abstract' => 'Penelitian ini merancang sistem irigasi presisi berbasis jaringan sensor nirkabel untuk lahan pertanian hortikultura. Sensor kelembapan tanah dan suhu udara digunakan untuk menentukan jadwal penyiraman otomatis. Hasil uji coba lapangan menunjukkan penghematan penggunaan air yang signifikan tanpa menurunkan kualitas tanaman.'],
            ['researcher' => 1, 'title' => 'Protokol Komunikasi Ringan untuk Perangkat IoT Berdaya Rendah', 'type' => 'prosiding', 'journal_name' => 'Prosiding Konferensi Nasional Teknologi Informasi', 'year' => 2025, 'doi_url' => null, 'abstract' => 'Makalah ini mengusulkan protokol komunikasi ringan untuk perangkat IoT berdaya rendah dengan mempertimbangkan keterbatasan bandwidth dan energi. Protokol diuji pada skenario jaringan sensor dalam ruangan dan luar ruangan. Hasilnya menunjukkan efisiensi energi lebih baik dibandingkan protokol referensi.'],
            ['researcher' => 1, 'title' => 'Sistem Pemantauan Kandang Ayam Cerdas Berbasis Internet of Things', 'type' => 'jurnal', 'journal_name' => 'Jurnal Pengembangan Teknologi Informasi dan Ilmu Komputer', 'year' => 2023, 'doi_url' => 'https://doi.org/10.33369/jptiik.2023.005', 'abstract' => 'Penelitian ini membangun sistem pemantauan kandang ayam cerdas berbasis IoT untuk memantau suhu, kelembapan, dan kadar amonia. Data ditampilkan pada dasbor web dan dikirimkan sebagai notifikasi ketika melewati ambang batas. Sistem membantu peternak menjaga kondisi kandang tetap optimal.'],
            ['researcher' => 2, 'title' => 'Optimasi Kendali Inverter pada Mikrogrid Surya Menggunakan Algoritma Prediktif', 'type' => 'jurnal', 'journal_name' => 'Jurnal Rekayasa Elektrika', 'year' => 2026, 'doi_url' => 'https://doi.org/10.17529/jre.2026.006', 'abstract' => 'Artikel ini menyajikan metode optimasi kendali inverter pada mikrogrid surya menggunakan algoritma prediktif berbasis data beban. Pendekatan ini bertujuan menjaga stabilitas tegangan dan meningkatkan efisiensi distribusi energi. Simulasi menunjukkan penurunan rugi daya dan peningkatan keandalan sistem.'],
            ['researcher' => 2, 'title' => 'Strategi Manajemen Energi Baterai untuk Sistem Pembangkit Hibrida', 'type' => 'prosiding', 'journal_name' => 'Prosiding Seminar Nasional Teknik Elektro', 'year' => 2024, 'doi_url' => null, 'abstract' => 'Penelitian ini mengusulkan strategi manajemen energi baterai pada sistem pembangkit hibrida surya-angin. Strategi pengisian dan pelepasan daya diatur berdasarkan prediksi beban harian. Hasil pengujian menunjukkan perpanjangan umur siklus baterai dan kestabilan pasokan energi.'],
            ['researcher' => 3, 'title' => 'Analisis Prediktif Tingkat Kelulusan Mahasiswa Menggunakan Random Forest', 'type' => 'jurnal', 'journal_name' => 'Jurnal Edukasi dan Penelitian Informatika', 'year' => 2025, 'doi_url' => 'https://doi.org/10.26418/jp.v11i1.2025.007', 'abstract' => 'Studi ini menerapkan algoritma random forest untuk memprediksi tingkat kelulusan mahasiswa berdasarkan data akademik dan kehadiran. Model digunakan sebagai alat bantu pengambilan keputusan bagi program studi dalam melakukan pendampingan dini. Evaluasi model menunjukkan nilai F1-score yang baik pada data uji.'],
            ['researcher' => 3, 'title' => 'Dasbor Analitik Data Akademik untuk Mendukung Keputusan Program Studi', 'type' => 'buku', 'journal_name' => 'Penerbit ITN Press', 'year' => 2024, 'doi_url' => null, 'abstract' => 'Buku ini membahas konsep dan praktik pembangunan dasbor analitik data akademik untuk perguruan tinggi. Materi mencakup pemodelan data, pemilihan metrik kinerja, visualisasi, serta studi kasus implementasi pada program studi. Buku ini ditujukan bagi pengelola akademik dan praktisi data.'],
            ['researcher' => 4, 'title' => 'Evaluasi Keamanan Aplikasi Web Kampus Menggunakan Metode OWASP Testing Guide', 'type' => 'jurnal', 'journal_name' => 'Jurnal Keamanan Siber dan Kriptografi', 'year' => 2026, 'doi_url' => 'https://doi.org/10.22146/jksk.2026.008', 'abstract' => 'Penelitian ini mengevaluasi keamanan aplikasi web kampus menggunakan metode OWASP Testing Guide. Pengujian mencakup identifikasi kerentanan injeksi, autentikasi, dan konfigurasi keamanan. Hasil evaluasi menghasilkan rekomendasi perbaikan prioritas untuk meningkatkan postur keamanan sistem.'],
            ['researcher' => 4, 'title' => 'Implementasi Skema Tanda Tangan Digital untuk Dokumen Akademik', 'type' => 'hki', 'journal_name' => 'Direktorat Jenderal Kekayaan Intelektual', 'year' => 2025, 'doi_url' => null, 'abstract' => 'Karya ini merupakan implementasi skema tanda tangan digital untuk pengesahan dokumen akademik seperti transkrip dan surat keterangan. Sistem menjamin keaslian, integritas, dan non-repudiasi dokumen melalui mekanisme kriptografi kunci publik. Implementasi ini mendukung transformasi layanan akademik digital yang aman.'],
        ];

        foreach ($publicationsData as $item) {
            $researcher = $researchers[$item['researcher']];
            $slug = Str::slug($item['title']);
            Publication::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'researcher_id' => $researcher->id,
                    'title' => $item['title'],
                    'slug' => $slug,
                    'type' => $item['type'],
                    'journal_name' => $item['journal_name'],
                    'year' => $item['year'],
                    'doi_url' => $item['doi_url'],
                    'abstract' => $item['abstract'],
                ]
            );
        }
    }
}
