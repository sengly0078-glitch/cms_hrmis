<?php

namespace Database\Seeders;

use App\Models\MainPage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MainPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'name_kh' => 'ទំព័រដើម',
                'name_en' => 'Home',
                'slug' => 'home',
                'level' => '1',
                'user_id' => 1,
                'status' => 2,
            ],
            [
                'name_kh' => 'ការិយាល័យ',
                'name_en' => 'Office',
                'slug' => 'office',
                'level' => '1',
                'user_id' => 1,
                'status' => 1,
            ],
            [
                'name_kh' => 'លិខិតបទដ្ឋានគតិយុត្ត',
                'name_en' => 'Legal Norms',
                'slug' => 'legal-norms',
                'level' => '1',
                'user_id' => 1,
                'status' => 1,
            ],
            [
                'name_kh' => 'កំណែទម្រង់រដ្ឋបាល',
                'name_en' => 'Administrative Reform',
                'slug' => 'administrative-reform',
                'level' => '1',
                'user_id' => 1,
                'status' => 1,
            ],
            [
                'name_kh' => 'ការបោះពុម្ពផ្សាយ',
                'name_en' => 'Publications',
                'slug' => 'publications',
                'level' => '1',
                'user_id' => 1,
                'status' => 1,
            ],
            [
                'name_kh' => 'ព័ត៌មាន និងឯកសារ',
                'name_en' => 'Information and Documents',
                'slug' => 'information-and-documents',
                'level' => '1',
                'user_id' => 1,
                'status' => 1,
            ],
            [
                'name_kh' => 'ទំនាក់ទំនង',
                'name_en' => 'Contact',
                'slug' => 'contact',
                'level' => '1',
                'user_id' => 1,
                'status' => 1,
            ],
        ];

        foreach ($pages as $page) {
            MainPage::create($page);
        }

    }
}
