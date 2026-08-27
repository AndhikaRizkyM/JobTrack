<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\ApplicationTimeline;
use App\Models\Interview;
use App\Models\Reminder;
use App\Models\MasterOption;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Seed Master Options for Dropdowns
        $masterData = [
            'status' => ['Disimpan', 'Dilamar', 'Peninjauan HR', 'Wawancara HR', 'Asesmen Teknis', 'Wawancara User', 'Wawancara Akhir', 'Penawaran Kerja', 'Diterima', 'Ditolak', 'Dibatalkan'],
            'source' => ['LinkedIn', 'Glints', 'Indeed', 'Jobstreet', 'Website Perusahaan', 'Rekomendasi', 'WhatsApp', 'Kalibrr', 'Lainnya'],
            'job_type' => ['Penuh Waktu', 'Kontrak', 'Magang', 'Paruh Waktu', 'Lepas Waktu'],
            'work_type' => ['WFO', 'Hybrid', 'WFH'],
            'priority' => ['Tinggi', 'Sedang', 'Rendah'],
        ];

        foreach ($masterData as $category => $options) {
            foreach ($options as $idx => $name) {
                MasterOption::firstOrCreate(
                    ['category' => $category, 'name' => $name],
                    ['sort_order' => $idx + 1, 'is_active' => true]
                );
            }
        }

        // 1. Create Admin User
        $admin = User::updateOrCreate(
            ['email' => 'admin@jobtrack.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        // 2. Create Regular Demo User
        $user = User::updateOrCreate(
            ['email' => 'andhika@jobtrack.com'],
            [
                'name' => 'Andhika Rizky',
                'password' => Hash::make('andhika123'),
                'is_admin' => false,
                'email_verified_at' => now(),
            ]
        );

        // 3. Sample Companies for Demo User
        $companiesData = [
            [
                'name' => 'GoTo Group',
                'industry' => 'Teknologi / E-Commerce',
                'website' => 'https://gotocompany.com',
                'address' => 'Jakarta, Indonesia',
                'notes' => 'Perusahaan teknologi di Indonesia, ekosistem Gojek & Tokopedia.',
            ],
            [
                'name' => 'Bank Central Asia (BCA)',
                'industry' => 'Perbankan & Layanan Keuangan',
                'website' => 'https://bca.co.id',
                'address' => 'Jakarta Pusat, Indonesia',
                'notes' => 'Bank terbesar dengan teknologi digital banking matang.',
            ],
            [
                'name' => 'Traveloka',
                'industry' => 'Teknologi Perjalanan / OTA',
                'website' => 'https://traveloka.com',
                'address' => 'Tangerang, Banten',
                'notes' => 'Unicorn travel tech terkemuka di Asia Tenggara.',
            ],
            [
                'name' => 'Bukalapak',
                'industry' => 'E-Commerce & Teknologi',
                'website' => 'https://bukalapak.com',
                'address' => 'Jakarta Selatan',
                'notes' => 'Tech unicorn fokus pada UMKM dan Mitra Bukalapak.',
            ],
        ];

        $companies = [];
        foreach ($companiesData as $cData) {
            $companies[] = Company::firstOrCreate(
                ['user_id' => $user->id, 'name' => $cData['name']],
                $cData
            );
        }

        // 4. Sample Job Applications
        $appsData = [
            [
                'company' => $companies[0], // GoTo
                'position' => 'Senior Backend Engineer (Laravel / Go)',
                'source' => 'LinkedIn',
                'job_url' => 'https://linkedin.com/jobs/view/123456',
                'job_type' => 'Penuh Waktu',
                'work_type' => 'Hybrida',
                'salary_range' => 'Rp 18.000.000 - Rp 25.000.000',
                'cv_version' => 'CV_Software_Engineer_2026.pdf',
                'applied_date' => Carbon::now()->subDays(15),
                'deadline' => Carbon::now()->addDays(5),
                'status' => 'Wawancara User',
                'priority' => 'Tinggi',
                'notes' => 'Fokus pada sistem microservices dan ketersediaan tinggi.',
                'timeline' => [
                    ['days' => 15, 'title' => 'Melamar via LinkedIn', 'desc' => 'Mengirimkan CV terbaru dan portofolio GitHub.', 'source' => 'LinkedIn'],
                    ['days' => 10, 'title' => 'Wawancara HR', 'desc' => 'Diskusi pengenalan latar belakang dan ekspektasi gaji.', 'source' => 'Telepon'],
                    ['days' => 5, 'title' => 'Asesmen Teknis Selesai', 'desc' => 'Menyelesaikan tes koding Laravel & Algoritma.', 'source' => 'Email'],
                    ['days' => 2, 'title' => 'Undangan Wawancara User', 'desc' => 'Jadwal wawancara bersama Engineering Manager.', 'source' => 'Email'],
                ],
                'interview' => [
                    'title' => 'Wawancara User - Engineering Manager',
                    'date' => Carbon::now()->addDays(2)->setHour(14)->setMinute(0),
                    'type' => 'Online',
                    'interviewer' => 'Budi Santoso (VP of Engineering)',
                    'link' => 'https://meet.google.com/abc-defg-hij',
                    'notes' => 'Persiapkan arsitektur caching Redis & CQRS pattern.',
                ]
            ],
            [
                'company' => $companies[1], // BCA
                'position' => 'Fullstack Developer',
                'source' => 'Jobstreet',
                'job_url' => 'https://jobstreet.co.id/job/789012',
                'job_type' => 'Penuh Waktu',
                'work_type' => 'WFO',
                'salary_range' => 'Rp 15.000.000 - Rp 20.000.000',
                'cv_version' => 'CV_Fullstack_2026.pdf',
                'applied_date' => Carbon::now()->subDays(20),
                'status' => 'Penawaran Kerja',
                'priority' => 'Tinggi',
                'notes' => 'Dapat penawaran gaji & tunjangan kesehatan penuh.',
                'timeline' => [
                    ['days' => 20, 'title' => 'Lamaran Diterima', 'desc' => 'Melamar melalui portal resmi karir BCA.', 'source' => 'Manual'],
                    ['days' => 14, 'title' => 'Wawancara HR', 'desc' => 'Wawancara budaya kerja dan kecocokan tim.', 'source' => 'Telepon'],
                    ['days' => 8, 'title' => 'Wawancara User & Tes Langsung', 'desc' => 'Wawancara teknis bersama tim IT Architecture.', 'source' => 'Email'],
                    ['days' => 3, 'title' => 'Penerimaan Surat Penawaran', 'desc' => 'Menerima draft surat penawaran kerja.', 'source' => 'Email'],
                ]
            ],
        ];

        foreach ($appsData as $aData) {
            $app = JobApplication::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'company_id' => $aData['company']->id,
                    'position' => $aData['position']
                ],
                [
                    'source' => $aData['source'],
                    'job_url' => $aData['job_url'],
                    'job_type' => $aData['job_type'],
                    'work_type' => $aData['work_type'],
                    'salary_range' => $aData['salary_range'],
                    'cv_version' => $aData['cv_version'],
                    'applied_date' => $aData['applied_date'],
                    'deadline' => $aData['deadline'] ?? null,
                    'status' => $aData['status'],
                    'priority' => $aData['priority'],
                    'notes' => $aData['notes'],
                ]
            );

            if ($app->timelines()->count() == 0) {
                foreach ($aData['timeline'] as $tInfo) {
                    ApplicationTimeline::create([
                        'job_application_id' => $app->id,
                        'date' => Carbon::now()->subDays($tInfo['days']),
                        'title' => $tInfo['title'],
                        'description' => $tInfo['desc'],
                        'source' => $tInfo['source'],
                    ]);
                }
            }

            if (isset($aData['interview']) && $app->interviews()->count() == 0) {
                Interview::create([
                    'job_application_id' => $app->id,
                    'title' => $aData['interview']['title'],
                    'interview_date' => $aData['interview']['date'],
                    'interview_type' => $aData['interview']['type'],
                    'interviewer' => $aData['interview']['interviewer'],
                    'meeting_link' => $aData['interview']['link'],
                    'notes' => $aData['interview']['notes'],
                    'result' => 'Scheduled',
                ]);
            }
        }
    }
}
