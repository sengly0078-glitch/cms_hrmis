<?php

namespace Database\Seeders;

use App\Models\MainPage;
use App\Models\SubPage;
use Illuminate\Database\Seeder;

class SubPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ១. បញ្ចូល Sub Page សម្រាប់ Main Page "ការិយាល័យ" (Office)
        $officePage = MainPage::where('slug', 'office')->first();

        if ($officePage) {
            $officeSubPages = [
                [
                    'name_kh' => 'ការិយាល័យកិច្ចការទូទៅ',
                    'name_en' => 'General Affairs Office',
                    'slug' => 'general-affairs-office',
                    'level' => '1',
                ],

                [
                    'name_kh' => 'ការិយាល័យបុគ្គលិក',
                    'name_en' => 'Staff Office',
                    'slug' => 'staff-office',
                    'level' => '2',
                ],
                [
                    'name_kh' => 'ការិយាល័យផែនការអភិវឌ្ឍធនធានមនុស្ស',
                    'name_en' => 'Human Resources Development Planning Office',
                    'slug' => 'hr-development-planning',
                    'level' => '3',
                ],
                [
                    'name_kh' => 'ការិយាល័យផែនការក្របខ័ណ្ឌ និងបៀវត្ស',
                    'name_en' => 'Framework Planning and Salary Office',
                    'slug' => 'framework-planning-and-salary',
                    'level' => '4',
                ],
                [
                    'name_kh' => 'ការិយាល័យគ្រប់គ្រងព័ត៌មានបុគ្គលិកអប់រំ',
                    'name_en' => 'Education Staff Information Management Office',
                    'slug' => 'education-staff-info-management',
                    'level' => '5',
                ],
            ];

            foreach ($officeSubPages as $item) {
                SubPage::create([
                    'main_page_id' => $officePage->id,
                    'name_kh' => $item['name_kh'],
                    'name_en' => $item['name_en'],
                    'slug' => $item['slug'],
                    'level' => $item['level'],
                    'user_id' => 1,
                    'status' => 1,
                ]);
            }
        }

        // ២. បញ្ចូល Sub Page សម្រាប់ Main Page "លិខិតបទដ្ឋានគតិយុត្ត" (Legal Norms)
        $legalNormsPage = MainPage::where('slug', 'legal-norms')->first();

        if ($legalNormsPage) {
            $legalSubPages = [
                [
                    'name_kh' => 'ព្រះរាជក្រម',
                    'name_en' => 'Royal Code',
                    'slug' => 'royal-code',
                    'level' => '1',
                ],
                [
                    'name_kh' => 'ព្រះរាជក្រឹត្យ',
                    'name_en' => 'Royal Decree',
                    'slug' => 'royal-decree',
                    'level' => '2',
                ],
                [
                    'name_kh' => 'សាចរាចរ',
                    'name_en' => 'Circular',
                    'slug' => 'circular',
                    'level' => '3',
                ],
                [
                    'name_kh' => 'ប្រកាស',
                    'name_en' => 'Prakas',
                    'slug' => 'prakas',
                    'level' => '4',
                ],
                [
                    'name_kh' => 'សេចក្ដីជូនដំណឹង',
                    'name_en' => 'Notification',
                    'slug' => 'notification',
                    'level' => '5',
                ],
                [
                    'name_kh' => 'សេចក្ដីសម្រេច',
                    'name_en' => 'Decision',
                    'slug' => 'decision',
                    'level' => '6',
                ],
                [
                    'name_kh' => 'ការតាំងស៊ប់',
                    'name_en' => 'Appointment',
                    'slug' => 'appointment',
                    'level' => '7',
                ],
                [
                    'name_kh' => 'ការឡើងឋាន្ដរស័ក្តិ',
                    'name_en' => 'Promotion',
                    'slug' => 'promotion',
                    'level' => '8',
                ],
                [
                    'name_kh' => 'លិខិត',
                    'name_en' => 'Letter',
                    'slug' => 'letter',
                    'level' => '9',
                ],
            ];

            foreach ($legalSubPages as $item) {
                SubPage::create([
                    'main_page_id' => $legalNormsPage->id,
                    'name_kh' => $item['name_kh'],
                    'name_en' => $item['name_en'],
                    'slug' => $item['slug'],
                    'level' => $item['level'],
                    'user_id' => 1,
                    'status' => 1,
                ]);
            }
        }
    }
}