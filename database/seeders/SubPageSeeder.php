<?php

namespace Database\Seeders;

use App\Models\Gallerries;
use App\Models\MainPage;
use App\Models\Post;
use App\Models\Slider;
use App\Models\SubPage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SubPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //I. Subpage
        // ១. បញ្ចូល Sub Page សម្រាប់ Main Page "ការិយាល័យ"
        $officePage = MainPage::where('slug', 'office')->first();

        if ($officePage) {
            $officeSubPages = [
                'ការិយាល័យកិច្ចការទូទៅ',
                'ការិយាល័យគ្រប់គ្រងព័ត៌មានបុគ្គលិកអប់រំ',
                'ការិយាល័យផែនការក្របខ័ណ្ឌ និងបៀវត្ស',
                'ការិយាល័យផែនការអភិវឌ្ឍធនធានមនុស្ស',
                'ការិយាល័យបុគ្គលិក',
            ];

            foreach ($officeSubPages as $nameKh) {
                SubPage::create([
                    'main_page_id' => $officePage->id,
                    'name_kh' => $nameKh,
                    'name_en' => Str::slug($nameKh), // បង្កើត Slug ស្វ័យប្រវត្តិ ឬអាចកែសម្រួលតាមក្រោយ
                    'slug' => Str::slug($nameKh),
                    'level' => '2',
                    'user_id' => 1,
                    'status' => 1,
                ]);
            }
        }

        // ២. បញ្ចូល Sub Page សម្រាប់ Main Page "លិខិតបទដ្ឋានគតិយុត្ត"
        $legalNormsPage = MainPage::where('slug', 'legal-norms')->first();

        if ($legalNormsPage) {
            $legalSubPages = [
                'ព្រះរាជក្រម',
                'ព្រះរាជក្រឹត្យ',
                'សាចរាចរ',
                'ប្រកាស',
                'សេចក្ដីជូនដំណឹង',
                'សេចក្ដីសម្រេច',
                'ការតាំងស៊ប់',
                'ការឡើងឋាន្ដរស័ក្តិ',
                'លិខិត',
            ];

            foreach ($legalSubPages as $nameKh) {
                SubPage::create([
                    'main_page_id' => $legalNormsPage->id,
                    'name_kh' => $nameKh,
                    'name_en' => Str::slug($nameKh),
                    'slug' => Str::slug($nameKh),
                    'level' => '2',
                    'user_id' => 1,
                    'status' => 1,
                ]);
            }
        }

        
    }
}
