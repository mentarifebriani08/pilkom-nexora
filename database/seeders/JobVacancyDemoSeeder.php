<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\JobVacancy;
use App\Models\Competency;
use Illuminate\Support\Facades\DB;

class JobVacancyDemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // PERUSAHAAN DEMO
            $companies = [
                'PT ASAIN' => [
                    'bidang_industri' => 'Teknologi Informasi',
                    'alamat' => 'Bandung, Jawa Barat',
                    'deskripsi' => 'Perusahaan teknologi untuk kebutuhan data demo NEXORA.',
                ],
                'NEXORA Digital Studio (Demo)' => [
                    'bidang_industri' => 'Software Development',
                    'alamat' => 'Bandung, Jawa Barat',
                    'deskripsi' => 'Perusahaan simulasi untuk demonstrasi lowongan NEXORA.',
                ],
                'Kreasi Visual Nusantara (Demo)' => [
                    'bidang_industri' => 'Desain Kreatif',
                    'alamat' => 'Jakarta, Indonesia',
                    'deskripsi' => 'Perusahaan simulasi bidang desain dan kreativitas.',
                ],
                'Data Insight Lab (Demo)' => [
                    'bidang_industri' => 'Data dan Analitik',
                    'alamat' => 'Yogyakarta, Indonesia',
                    'deskripsi' => 'Perusahaan simulasi bidang pengolahan data.',
                ],
                'EduTech Indonesia (Demo)' => [
                    'bidang_industri' => 'Pendidikan dan Teknologi',
                    'alamat' => 'Bandung, Jawa Barat',
                    'deskripsi' => 'Perusahaan simulasi bidang pendidikan digital.',
                ],
            ];

            $companyIds = [];

            foreach ($companies as $name => $data) {
                $company = Company::firstOrCreate(
                    ['nama_perusahaan' => $name],
                    array_merge($data, [
                        'user_id' => null,
                        'status_verifikasi' => 'verified',
                    ])
                );

                $companyIds[$name] = $company->id;
            }

            // KOMPETENSI YANG SUDAH ADA DI DATABASE
            $competencyIds = Competency::pluck('id', 'nama_kompetensi');

            // DATA 20 LOWONGAN DEMO
            $vacancies = [
                [
                    'company' => 'PT ASAIN',
                    'title' => 'Laravel Web Developer Intern',
                    'type' => 'internship',
                    'location' => 'Bandung (Hybrid)',
                    'description' => 'Membantu pengembangan aplikasi web menggunakan Laravel serta melakukan pemeliharaan fitur aplikasi.',
                    'qualification' => 'Mahasiswa aktif atau fresh graduate. Memahami PHP, Laravel, HTML, CSS, dan MySQL. Memiliki kemauan belajar dan mampu bekerja dalam tim.',
                    'skills' => ['PHP', 'Laravel', 'MySQL', 'HTML', 'CSS', 'Teamwork'],
                ],
                [
                    'company' => 'NEXORA Digital Studio (Demo)',
                    'title' => 'Frontend Developer Intern',
                    'type' => 'internship',
                    'location' => 'Bandung (Remote)',
                    'description' => 'Membantu membangun tampilan website yang responsif dan mudah digunakan.',
                    'qualification' => 'Memahami HTML, CSS, JavaScript, dan dasar responsive web design.',
                    'skills' => ['HTML', 'CSS', 'JavaScript', 'Tailwind CSS'],
                ],
                [
                    'company' => 'NEXORA Digital Studio (Demo)',
                    'title' => 'Backend Developer Junior',
                    'type' => 'full_time',
                    'location' => 'Jakarta',
                    'description' => 'Mengembangkan API, mengelola database, dan mendukung integrasi sistem.',
                    'qualification' => 'Menguasai dasar PHP atau Java, database relasional, dan pemecahan masalah.',
                    'skills' => ['PHP', 'Laravel', 'MySQL', 'Database Design', 'Problem Solving'],
                ],
                [
                    'company' => 'PT ASAIN',
                    'title' => 'Full Stack Web Developer',
                    'type' => 'full_time',
                    'location' => 'Bandung',
                    'description' => 'Mengembangkan aplikasi web dari sisi frontend hingga backend.',
                    'qualification' => 'Memahami JavaScript, PHP, framework web, dan pengelolaan database.',
                    'skills' => ['PHP', 'JavaScript', 'Laravel', 'MySQL', 'HTML', 'CSS'],
                ],
                [
                    'company' => 'NEXORA Digital Studio (Demo)',
                    'title' => 'Web Developer Freelance',
                    'type' => 'freelance',
                    'location' => 'Remote',
                    'description' => 'Mengerjakan proyek website sederhana sesuai kebutuhan klien.',
                    'qualification' => 'Memiliki pemahaman dasar pengembangan website dan komunikasi yang baik.',
                    'skills' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'Communication'],
                ],
                [
                    'company' => 'NEXORA Digital Studio (Demo)',
                    'title' => 'Java Programmer Intern',
                    'type' => 'internship',
                    'location' => 'Yogyakarta',
                    'description' => 'Mendukung pengembangan aplikasi berbasis Java dan pengujian program.',
                    'qualification' => 'Mahasiswa bidang informatika yang memahami dasar pemrograman berorientasi objek.',
                    'skills' => ['Java', 'Problem Solving', 'Teamwork'],
                ],

                [
                    'company' => 'Kreasi Visual Nusantara (Demo)',
                    'title' => 'UI/UX Designer Intern',
                    'type' => 'internship',
                    'location' => 'Bandung (Hybrid)',
                    'description' => 'Membuat wireframe, prototype, dan rancangan antarmuka aplikasi.',
                    'qualification' => 'Memahami prinsip UI/UX dan mampu menggunakan Figma.',
                    'skills' => ['UI/UX Design', 'Figma', 'Communication'],
                ],
                [
                    'company' => 'Kreasi Visual Nusantara (Demo)',
                    'title' => 'Graphic Designer',
                    'type' => 'part_time',
                    'location' => 'Jakarta',
                    'description' => 'Membuat desain visual untuk kebutuhan media sosial dan promosi digital.',
                    'qualification' => 'Memiliki kreativitas, memahami desain grafis, dan mampu bekerja sesuai deadline.',
                    'skills' => ['Graphic Design', 'Communication', 'Time Management'],
                ],
                [
                    'company' => 'Kreasi Visual Nusantara (Demo)',
                    'title' => 'Product Designer Junior',
                    'type' => 'full_time',
                    'location' => 'Bandung',
                    'description' => 'Mendukung proses perancangan produk digital berdasarkan kebutuhan pengguna.',
                    'qualification' => 'Memahami user-centered design, Figma, dan proses pembuatan prototype.',
                    'skills' => ['UI/UX Design', 'Figma', 'Problem Solving', 'Teamwork'],
                ],
                [
                    'company' => 'Kreasi Visual Nusantara (Demo)',
                    'title' => 'Social Media Visual Designer',
                    'type' => 'freelance',
                    'location' => 'Remote',
                    'description' => 'Membuat materi visual untuk kampanye dan konten media sosial.',
                    'qualification' => 'Memahami prinsip desain grafis dan komunikasi visual.',
                    'skills' => ['Graphic Design', 'Figma', 'Communication'],
                ],

                [
                    'company' => 'Data Insight Lab (Demo)',
                    'title' => 'Data Analyst Intern',
                    'type' => 'internship',
                    'location' => 'Jakarta (Hybrid)',
                    'description' => 'Membantu mengolah, membersihkan, dan menganalisis data untuk menghasilkan laporan.',
                    'qualification' => 'Memahami dasar Python, database, dan analisis data.',
                    'skills' => ['Python', 'MySQL', 'PostgreSQL', 'Problem Solving'],
                ],
                [
                    'company' => 'Data Insight Lab (Demo)',
                    'title' => 'Database Administrator Junior',
                    'type' => 'full_time',
                    'location' => 'Bandung',
                    'description' => 'Mendukung pengelolaan database dan pemeliharaan struktur data.',
                    'qualification' => 'Memahami SQL, relasi tabel, dan konsep database.',
                    'skills' => ['MySQL', 'PostgreSQL', 'Database Design'],
                ],
                [
                    'company' => 'Data Insight Lab (Demo)',
                    'title' => 'Python Developer Intern',
                    'type' => 'internship',
                    'location' => 'Remote',
                    'description' => 'Mendukung pengembangan program berbasis Python untuk kebutuhan pengolahan data.',
                    'qualification' => 'Memahami dasar Python, algoritma, dan pemecahan masalah.',
                    'skills' => ['Python', 'Problem Solving', 'Teamwork'],
                ],
                [
                    'company' => 'Data Insight Lab (Demo)',
                    'title' => 'Data Entry dan Reporting',
                    'type' => 'part_time',
                    'location' => 'Yogyakarta',
                    'description' => 'Membantu pengelolaan data dan penyusunan laporan operasional.',
                    'qualification' => 'Teliti, mampu mengelola data, dan memiliki manajemen waktu yang baik.',
                    'skills' => ['MySQL', 'Communication', 'Time Management'],
                ],

                [
                    'company' => 'EduTech Indonesia (Demo)',
                    'title' => 'Digital Marketing Intern',
                    'type' => 'internship',
                    'location' => 'Bandung',
                    'description' => 'Mendukung kegiatan pemasaran digital dan evaluasi konten promosi.',
                    'qualification' => 'Kreatif, komunikatif, dan mampu bekerja dalam tim.',
                    'skills' => ['Communication', 'Teamwork', 'Time Management'],
                ],
                [
                    'company' => 'EduTech Indonesia (Demo)',
                    'title' => 'Content Creator Part Time',
                    'type' => 'part_time',
                    'location' => 'Remote',
                    'description' => 'Membuat konten edukasi untuk media digital.',
                    'qualification' => 'Memiliki kemampuan komunikasi dan kreativitas dalam menyampaikan informasi.',
                    'skills' => ['Communication', 'Graphic Design', 'Time Management'],
                ],
                [
                    'company' => 'EduTech Indonesia (Demo)',
                    'title' => 'Digital Project Assistant',
                    'type' => 'internship',
                    'location' => 'Bandung',
                    'description' => 'Membantu koordinasi kegiatan proyek pengembangan platform pendidikan.',
                    'qualification' => 'Mampu berkomunikasi, bekerja sama, dan mengatur prioritas pekerjaan.',
                    'skills' => ['Leadership', 'Teamwork', 'Communication', 'Time Management'],
                ],
                [
                    'company' => 'EduTech Indonesia (Demo)',
                    'title' => 'IT Learning Assistant',
                    'type' => 'part_time',
                    'location' => 'Bandung',
                    'description' => 'Mendukung kegiatan pembelajaran teknologi dan pendampingan peserta.',
                    'qualification' => 'Memahami dasar pemrograman dan mampu menjelaskan materi dengan baik.',
                    'skills' => ['Python', 'Java', 'Communication', 'Teamwork'],
                ],
                [
                    'company' => 'NEXORA Digital Studio (Demo)',
                    'title' => 'C++ Programming Tutor',
                    'type' => 'freelance',
                    'location' => 'Remote',
                    'description' => 'Membantu peserta mempelajari dasar pemrograman menggunakan C++.',
                    'qualification' => 'Memahami dasar C++ dan memiliki kemampuan komunikasi yang baik.',
                    'skills' => ['C++', 'Problem Solving', 'Communication'],
                ],
                [
                    'company' => 'PT ASAIN',
                    'title' => 'IT Support Intern',
                    'type' => 'internship',
                    'location' => 'Bandung',
                    'description' => 'Membantu dokumentasi teknis, pemeliharaan sistem, dan dukungan operasional IT.',
                    'qualification' => 'Mahasiswa aktif bidang teknologi informasi, komunikatif, dan mampu bekerja sama.',
                    'skills' => ['MySQL', 'Problem Solving', 'Communication', 'Teamwork'],
                ],
            ];

            foreach ($vacancies as $index => $data) {
                $vacancy = JobVacancy::updateOrCreate(
                    [
                        'company_id' => $companyIds[$data['company']],
                        'judul_lowongan' => $data['title'],
                    ],
                    [
                        'deskripsi' => $data['description'],
                        'kualifikasi' => $data['qualification'],
                        'jenis_pekerjaan' => $data['type'],
                        'lokasi' => $data['location'],
                        'tanggal_publikasi' => today(),
                        'batas_lamaran' => today()->addDays(30 + ($index % 3) * 15),
                        'status' => 'published',
                    ]
                );

                $syncData = [];

                foreach ($data['skills'] as $skill) {
                    if ($competencyIds->has($skill)) {
                        $syncData[$competencyIds[$skill]] = [
                            'required_level' => 'intermediate',
                            'is_mandatory' => true,
                        ];
                    }
                }

                $vacancy->competencies()->sync($syncData);
            }

            $this->command?->info('20 lowongan demo NEXORA berhasil disiapkan.');
        });
    }
}
