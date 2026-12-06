<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Competency;

class CompetencySeeder extends Seeder
{
    public function run(): void
    {
        $competencies = [
            // Programming
            [
                'nama_kompetensi' => 'PHP',
                'kategori' => 'Programming',
                'deskripsi' => 'Kemampuan mengembangkan aplikasi menggunakan bahasa pemrograman PHP.',
            ],
            [
                'nama_kompetensi' => 'JavaScript',
                'kategori' => 'Programming',
                'deskripsi' => 'Kemampuan membangun interaksi dan fungsionalitas aplikasi menggunakan JavaScript.',
            ],
            [
                'nama_kompetensi' => 'Python',
                'kategori' => 'Programming',
                'deskripsi' => 'Kemampuan mengembangkan program dan mengolah data menggunakan Python.',
            ],
            [
                'nama_kompetensi' => 'Java',
                'kategori' => 'Programming',
                'deskripsi' => 'Kemampuan mengembangkan aplikasi menggunakan bahasa pemrograman Java.',
            ],
            [
                'nama_kompetensi' => 'C++',
                'kategori' => 'Programming',
                'deskripsi' => 'Kemampuan membuat program menggunakan bahasa C++.',
            ],
            [
                'nama_kompetensi' => 'Laravel',
                'kategori' => 'Programming',
                'deskripsi' => 'Kemampuan membangun aplikasi web menggunakan framework Laravel.',
            ],

            // Database
            [
                'nama_kompetensi' => 'MySQL',
                'kategori' => 'Database',
                'deskripsi' => 'Kemampuan mengelola basis data relasional menggunakan MySQL.',
            ],
            [
                'nama_kompetensi' => 'PostgreSQL',
                'kategori' => 'Database',
                'deskripsi' => 'Kemampuan mengelola basis data relasional menggunakan PostgreSQL.',
            ],
            [
                'nama_kompetensi' => 'Database Design',
                'kategori' => 'Database',
                'deskripsi' => 'Kemampuan merancang struktur dan relasi basis data.',
            ],

            // Design
            [
                'nama_kompetensi' => 'UI/UX Design',
                'kategori' => 'Design',
                'deskripsi' => 'Kemampuan merancang antarmuka dan pengalaman pengguna aplikasi.',
            ],
            [
                'nama_kompetensi' => 'Figma',
                'kategori' => 'Design',
                'deskripsi' => 'Kemampuan membuat desain antarmuka dan prototipe menggunakan Figma.',
            ],
            [
                'nama_kompetensi' => 'Graphic Design',
                'kategori' => 'Design',
                'deskripsi' => 'Kemampuan membuat desain visual untuk berbagai kebutuhan komunikasi.',
            ],

            // Web Development
            [
                'nama_kompetensi' => 'HTML',
                'kategori' => 'Web Development',
                'deskripsi' => 'Kemampuan menyusun struktur halaman web menggunakan HTML.',
            ],
            [
                'nama_kompetensi' => 'CSS',
                'kategori' => 'Web Development',
                'deskripsi' => 'Kemampuan mengatur tampilan dan tata letak halaman web menggunakan CSS.',
            ],
            [
                'nama_kompetensi' => 'Tailwind CSS',
                'kategori' => 'Web Development',
                'deskripsi' => 'Kemampuan membangun tampilan web menggunakan utility-first CSS framework.',
            ],

            // Soft Skills
            [
                'nama_kompetensi' => 'Communication',
                'kategori' => 'Soft Skills',
                'deskripsi' => 'Kemampuan menyampaikan informasi dan berkomunikasi secara efektif.',
            ],
            [
                'nama_kompetensi' => 'Teamwork',
                'kategori' => 'Soft Skills',
                'deskripsi' => 'Kemampuan bekerja sama dan berkolaborasi dalam tim.',
            ],
            [
                'nama_kompetensi' => 'Problem Solving',
                'kategori' => 'Soft Skills',
                'deskripsi' => 'Kemampuan menganalisis masalah dan menentukan solusi yang tepat.',
            ],
            [
                'nama_kompetensi' => 'Leadership',
                'kategori' => 'Soft Skills',
                'deskripsi' => 'Kemampuan mengarahkan dan mengoordinasikan kerja tim.',
            ],
            [
                'nama_kompetensi' => 'Time Management',
                'kategori' => 'Soft Skills',
                'deskripsi' => 'Kemampuan mengatur waktu dan menentukan prioritas pekerjaan.',
            ],
        ];

        foreach ($competencies as $competency) {
            Competency::firstOrCreate(
                ['nama_kompetensi' => $competency['nama_kompetensi']],
                [
                    'kategori' => $competency['kategori'],
                    'deskripsi' => $competency['deskripsi'],
                ]
            );
        }
    }
}
