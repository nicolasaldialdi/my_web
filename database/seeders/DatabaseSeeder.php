<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Bus;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Su<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Bus;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(BusSeeder::class);

        $data = [
            'name'     => 'Admin 27 Trans',
            'password' => Hash::make('password123'),
        ];

        if (Schema::hasColumn('users', 'role')) {
            $data['role'] = 'admin';
        }

        User::updateOrCreate(
            ['email' => 'admin@27trans.com'],
            $data
        );

        if (Schema::hasTable('buses') && Schema::hasTable('projects')) {
            foreach (Bus::all() as $bus) {
                $projectData = [
                    'technology'  => $bus->kelas_bus ?? 'Executive Class',
                    'status'      => 'Aktif',
                    'image'       => $bus->image,
                    'description' => "Armada {$bus->nama_bus} ({$bus->kelas_bus}) dengan rute {$bus->kode_rute}.",
                ];

                if (Schema::hasColumn('projects', 'plat_nomor')) {
                    $projectData['plat_nomor'] = $bus->plat_nomor;
                }
                if (Schema::hasColumn('projects', 'rute')) {
                    $projectData['rute'] = $bus->kode_rute;
                }
                if (Schema::hasColumn('projects', 'kapasitas')) {
                    $projectData['kapasitas'] = ($bus->kapasitas_kursi ?? '-') . ' Kursi';
                }
                if (Schema::hasColumn('projects', 'fasilitas')) {
                    $projectData['fasilitas'] = $bus->fasilitas;
                }
                if (Schema::hasColumn('projects', 'harga')) {
                    $projectData['harga'] = 'Rp ' . number_format((int) ($bus->harga_tiket ?? 0), 0, ',', '.');
                }

                Project::updateOrCreate(
                    ['title' => $bus->nama_bus],
                    $projectData
                );
            }
        }

        if (Schema::hasTable('company_profiles')) {
            CompanyProfile::updateOrCreate(
                ['id' => 1],
                [
                    'company_name' => 'PO. 27 Trans',
                    'tagline'      => 'Perjalanan Nyaman & Berkelas Antar Kota Antar Provinsi',
                    'about'        => 'PO. 27 Trans melayani perjalanan penumpang AKAP dengan armada modern mulai dari Executive Class, President Class, Sleeper Family, hingga President Sleeper Double Decker.',
                    'vision'       => 'Menjadi perusahaan transportasi darat pilihan utama yang aman, nyaman, tepat waktu, dan berstandar layanan prima.',
                    'mission'      => 'Menyediakan armada terawat, kru profesional, serta pelayanan pelanggan responsif di setiap rute perjalanan.',
                    'address'      => 'Malang – Jawa Timur (Jaringan Rute Jawa & Bali)',
                    'phone'        => '0812-0000-2727',
                    'email'        => 'info@27trans.com',
                ]
            );
        }

        if (Schema::hasTable('services')) {
            $servicesData = [
                [
                    'name'         => 'Executive Class',
                    'service_type' => 'Layanan Bus AKAP',
                    'price'        => 375000,
                    'facilities'   => 'AC, Reclining Seat, Leg Rest, USB Charger, Toilet, Snack & Service Makan',
                    'description'  => 'Kelas reguler premium untuk perjalanan nyaman antarkota Jawa dan Bali.',
                    'image'        => null,
                    'status'       => 'Aktif',
                ],
                [
                    'name'         => 'President Class',
                    'service_type' => 'Layanan Bus AKAP',
                    'price'        => 520000,
                    'facilities'   => 'Captain Seat, Leg Rest, AVOD, Free Wifi, Snack Box, Makan Berat, Toilet',
                    'description'  => 'Kursi captain seat lega dengan fasilitas hiburan dan servis makan lengkap.',
                    'image'        => null,
                    'status'       => 'Aktif',
                ],
                [
                    'name'         => 'President Sleeper Double Decker',
                    'service_type' => 'Layanan Sleeper VIP',
                    'price'        => 545000,
                    'facilities'   => 'Private Sleeper Cabin, Full AVOD, Selimut Premium, Toilet Eksklusif',
                    'description'  => 'Kabin tidur privat di bus tingkat untuk istirahat maksimal sepanjang perjalanan malam.',
                    'image'        => null,
                    'status'       => 'Aktif',
                ],
            ];

            foreach ($servicesData as $item) {
                Service::updateOrCreate(['name' => $item['name']], $item);
            }
        }

        if (Schema::hasTable('articles')) {
            $articlesData = [
                [
                    'title'    => 'Layanan Rute Malang – Bandung & Jakarta Bersama PO. 27 Trans',
                    'category' => 'Info Rute',
                    'summary'  => 'Jadwal keberangkatan rutin dengan pilihan kelas Executive, President, hingga Sleeper.',
                    'content'  => 'PO. 27 Trans terus menghadirkan perjalanan nyaman untuk rute Malang menuju Bandung, Jakarta, Tangerang, hingga Denpasar dengan perawatan armada berkala dan kru berpengalaman.',
                    'image'    => null,
                    'status'   => 'Published',
                ],
                [
                    'title'    => 'Tips Nyaman Perjalanan Jauh Menggunakan Armada Sleeper Bus',
                    'category' => 'Tips Perjalanan',
                    'summary'  => 'Panduan singkat menyiapkan perlengkapan pribadi sebelum keberangkatan malam.',
                    'content'  => 'Gunakan pakaian yang nyaman, siapkan earphone pribadi untuk hiburan, dan datang lebih awal ke titik keberangkatan agar proses check-in berjalan lancar.',
                    'image'    => null,
                    'status'   => 'Published',
                ],
                [
                    'title'    => 'Standar Kebersihan & Keamanan Kabin PO. 27 Trans',
                    'category' => 'Operasional',
                    'summary'  => 'Pengecekan armada dan kebersihan interior sebelum unit diberangkatkan.',
                    'content'  => 'Setiap unit menjalani pemeriksaan teknis serta pembersihan kabin, bantal, selimut, dan toilet sebelum melayani penumpang.',
                    'image'    => null,
                    'status'   => 'Published',
                ],
            ];

            foreach ($articlesData as $item) {
                Article::updateOrCreate(['title' => $item['title']], $item);
            }
        }

        if (Schema::hasTable('galleries')) {
            $galleriesData = [
                [
                    'title'    => 'Armada 27 Trans Zeus',
                    'category' => 'Armada',
                    'caption'  => 'Unit Executive Class rute Malang – Bandung.',
                    'image'    => 'bus1.jpg',
                    'status'   => 'Tampil',
                ],
                [
                    'title'    => 'Armada 27 Trans Ares',
                    'category' => 'Armada',
                    'caption'  => 'Unit Executive Class rute Malang – Denpasar, Bali.',
                    'image'    => 'bus2.jpg',
                    'status'   => 'Tampil',
                ],
                [
                    'title'    => 'Armada 27 Trans Apollo',
                    'category' => 'Armada',
                    'caption'  => 'Unit Evening Class rute Malang – Kalideres, Jakarta Barat.',
                    'image'    => 'bus3.jpg',
                    'status'   => 'Tampil',
                ],
                [
                    'title'    => 'Armada 27 Trans Poseidon',
                    'category' => 'Double Decker',
                    'caption'  => 'Unit Double Decker rute Malang – Poris Plawad, Tangerang.',
                    'image'    => 'bus7.jpg',
                    'status'   => 'Tampil',
                ],
            ];

            foreach ($galleriesData as $item) {
                Gallery::updateOrCreate(['title' => $item['title']], $item);
            }
        }
    }
}pport\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'name'     => 'Admin 27 Trans',
            'password' => Hash::make('password123'),
        ];

        if (Schema::hasColumn('users', 'role')) {
            $data['role'] = 'admin';
        }

        User::updateOrCreate(
            ['email' => 'admin@27trans.com'],
            $data
        );

        if (Schema::hasTable('buses') && Schema::hasTable('projects')) {
            foreach (Bus::all() as $bus) {
                $projectData = [
                    'technology'  => $bus->kelas_bus ?? 'Executive Class',
                    'status'      => 'Aktif',
                    'image'       => $bus->image,
                    'description' => "Armada {$bus->nama_bus} ({$bus->kelas_bus}) dengan rute {$bus->kode_rute}.",
                ];

                if (Schema::hasColumn('projects', 'plat_nomor')) {
                    $projectData['plat_nomor'] = $bus->plat_nomor;
                }
                if (Schema::hasColumn('projects', 'rute')) {
                    $projectData['rute'] = $bus->kode_rute;
                }
                if (Schema::hasColumn('projects', 'kapasitas')) {
                    $projectData['kapasitas'] = ($bus->kapasitas_kursi ?? '-') . ' Kursi';
                }
                if (Schema::hasColumn('projects', 'fasilitas')) {
                    $projectData['fasilitas'] = $bus->fasilitas;
                }
                if (Schema::hasColumn('projects', 'harga')) {
                    $projectData['harga'] = 'Rp ' . number_format((int) ($bus->harga_tiket ?? 0), 0, ',', '.');
                }

                Project::updateOrCreate(
                    ['title' => $bus->nama_bus],
                    $projectData
                );
            }
        }

        if (Schema::hasTable('company_profiles')) {
            CompanyProfile::updateOrCreate(
                ['id' => 1],
                [
                    'company_name' => 'PO. 27 Trans',
                    'tagline'      => 'Perjalanan Nyaman & Berkelas Antar Kota Antar Provinsi',
                    'about'        => 'PO. 27 Trans melayani perjalanan penumpang AKAP dengan armada modern mulai dari Executive Class, President Class, Sleeper Family, hingga President Sleeper Double Decker.',
                    'vision'       => 'Menjadi perusahaan transportasi darat pilihan utama yang aman, nyaman, tepat waktu, dan berstandar layanan prima.',
                    'mission'      => 'Menyediakan armada terawat, kru profesional, serta pelayanan pelanggan responsif di setiap rute perjalanan.',
                    'address'      => 'Malang – Jawa Timur (Jaringan Rute Jawa & Bali)',
                    'phone'        => '0812-0000-2727',
                    'email'        => 'info@27trans.com',
                ]
            );
        }

        if (Schema::hasTable('services')) {
            $servicesData = [
                [
                    'name'         => 'Executive Class',
                    'service_type' => 'Layanan Bus AKAP',
                    'price'        => 375000,
                    'facilities'   => 'AC, Reclining Seat, Leg Rest, USB Charger, Toilet, Snack & Service Makan',
                    'description'  => 'Kelas reguler premium untuk perjalanan nyaman antarkota Jawa dan Bali.',
                    'image'        => null,
                    'status'       => 'Aktif',
                ],
                [
                    'name'         => 'President Class',
                    'service_type' => 'Layanan Bus AKAP',
                    'price'        => 520000,
                    'facilities'   => 'Captain Seat, Leg Rest, AVOD, Free Wifi, Snack Box, Makan Berat, Toilet',
                    'description'  => 'Kursi captain seat lega dengan fasilitas hiburan dan servis makan lengkap.',
                    'image'        => null,
                    'status'       => 'Aktif',
                ],
                [
                    'name'         => 'President Sleeper Double Decker',
                    'service_type' => 'Layanan Sleeper VIP',
                    'price'        => 545000,
                    'facilities'   => 'Private Sleeper Cabin, Full AVOD, Selimut Premium, Toilet Eksklusif',
                    'description'  => 'Kabin tidur privat di bus tingkat untuk istirahat maksimal sepanjang perjalanan malam.',
                    'image'        => null,
                    'status'       => 'Aktif',
                ],
            ];

            foreach ($servicesData as $item) {
                Service::updateOrCreate(['name' => $item['name']], $item);
            }
        }

        if (Schema::hasTable('articles')) {
            $articlesData = [
                [
                    'title'    => 'Layanan Rute Malang – Bandung & Jakarta Bersama PO. 27 Trans',
                    'category' => 'Info Rute',
                    'summary'  => 'Jadwal keberangkatan rutin dengan pilihan kelas Executive, President, hingga Sleeper.',
                    'content'  => 'PO. 27 Trans terus menghadirkan perjalanan nyaman untuk rute Malang menuju Bandung, Jakarta, Tangerang, hingga Denpasar dengan perawatan armada berkala dan kru berpengalaman.',
                    'image'    => null,
                    'status'   => 'Published',
                ],
                [
                    'title'    => 'Tips Nyaman Perjalanan Jauh Menggunakan Armada Sleeper Bus',
                    'category' => 'Tips Perjalanan',
                    'summary'  => 'Panduan singkat menyiapkan perlengkapan pribadi sebelum keberangkatan malam.',
                    'content'  => 'Gunakan pakaian yang nyaman, siapkan earphone pribadi untuk hiburan, dan datang lebih awal ke titik keberangkatan agar proses check-in berjalan lancar.',
                    'image'    => null,
                    'status'   => 'Published',
                ],
                [
                    'title'    => 'Standar Kebersihan & Keamanan Kabin PO. 27 Trans',
                    'category' => 'Operasional',
                    'summary'  => 'Pengecekan armada dan kebersihan interior sebelum unit diberangkatkan.',
                    'content'  => 'Setiap unit menjalani pemeriksaan teknis serta pembersihan kabin, bantal, selimut, dan toilet sebelum melayani penumpang.',
                    'image'    => null,
                    'status'   => 'Published',
                ],
            ];

            foreach ($articlesData as $item) {
                Article::updateOrCreate(['title' => $item['title']], $item);
            }
        }

        if (Schema::hasTable('galleries')) {
            $galleriesData = [
                [
                    'title'    => 'Armada 27 Trans Zeus',
                    'category' => 'Armada',
                    'caption'  => 'Unit Executive Class rute Malang – Bandung.',
                    'image'    => 'bus1.jpg',
                    'status'   => 'Tampil',
                ],
                [
                    'title'    => 'Armada 27 Trans Ares',
                    'category' => 'Armada',
                    'caption'  => 'Unit Executive Class rute Malang – Denpasar, Bali.',
                    'image'    => 'bus2.jpg',
                    'status'   => 'Tampil',
                ],
                [
                    'title'    => 'Armada 27 Trans Apollo',
                    'category' => 'Armada',
                    'caption'  => 'Unit Evening Class rute Malang – Kalideres, Jakarta Barat.',
                    'image'    => 'bus3.jpg',
                    'status'   => 'Tampil',
                ],
                [
                    'title'    => 'Armada 27 Trans Poseidon',
                    'category' => 'Double Decker',
                    'caption'  => 'Unit Double Decker rute Malang – Poris Plawad, Tangerang.',
                    'image'    => 'bus7.jpg',
                    'status'   => 'Tampil',
                ],
            ];

            foreach ($galleriesData as $item) {
                Gallery::updateOrCreate(['title' => $item['title']], $item);
            }
        }
    }
}
