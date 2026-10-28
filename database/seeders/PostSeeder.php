<?php

namespace Database\Seeders;

use App\Models\MainPage;
use App\Models\Post;
use App\Models\SubPage;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // យក User, MainPage និង SubPage ដំបូងមកប្រើប្រាស់ (បើមាន)
        $user = User::first();
        $userId = $user ? $user->id : 1;

        $mainPage = MainPage::first();
        $mainPageId = $mainPage ? $mainPage->id : null;

        $subPage = SubPage::first();
        $subPageId = $subPage ? $subPage->id : null;

        $posts = [
            [
                'main_page_id' => $mainPageId,
                'sub_page_id' => $subPageId,
                'user_id' => $userId,
                'name_en' => 'hrmis-update-2026',
                'title' => 'ប្រព័ន្ធគ្រប់គ្រងរដ្ឋបាលថ្មី ឆ្នាំ២០២៦',
                'content' => 'ការដាក់ឱ្យដំណើរការប្រព័ន្ធគ្រប់គ្រងរដ្ឋបាលមន្ត្រីរាជការស៊ីវិលបែបឌីជីថល ដើម្បីធានាបាននូវប្រសិទ្ធភាពការងារ។',
                'image' => 'frontend/assets/imagecms/picture/pic1.jpg',
                'status' => '1',
            ],
            [
                'main_page_id' => $mainPageId,
                'sub_page_id' => $subPageId,
                'user_id' => $userId,
                'name_en' => 'capacity-building-workshop',
                'title' => 'សទនាស្នាដៃ និងការពង្រឹងសមត្ថភាពមន្ត្រី',
                'content' => 'ការបណ្តុះបណ្តាលវិជ្ជាជីវៈ និងការពង្រឹងសមត្ថភាពការងារប្រចាំថ្ងៃជូនដល់មន្ត្រីរាជការនៃกระทรวง។',
                'image' => 'frontend/assets/imagecms/picture/pic2.jpg',
                'status' => '1',
            ],
            [
                'main_page_id' => $mainPageId,
                'sub_page_id' => $subPageId,
                'user_id' => $userId,
                'name_en' => 'annual-review-meeting',
                'title' => 'កិច្ចប្រជុំបូកសរុបលទ្ធផលការងារប្រចាំឆ្នាំ',
                'content' => 'របាយការណ៍វឌ្ឍនភាព និងទិសដៅការងារបន្តសម្រាប់ក្រសួងស្ថាប័នក្នុងឆ្នាំថ្មី។',
                'image' => 'frontend/assets/imagecms/picture/pic3.jpg',
                'status' => '1',
            ],
            [
                'main_page_id' => $mainPageId,
                'sub_page_id' => $subPageId,
                'user_id' => $userId,
                'name_en' => 'central-department-meeting',
                'title' => 'កិច្ចប្រជុំពិភាក្សាជាមួយតំណាងអង្គភាពថ្នាក់កណ្តាល',
                'content' => 'កិច្ចប្រជុំពិភាក្សាការងាររវាងអង្គភាពថ្នាក់កណ្តាល និងមន្ទីរអប់រំ យុវជន និងកីឡារាជធានី-ខេត្ត ដើម្បីវាយតម្លៃវឌ្ឍនភាពការងារ។',
                'image' => 'frontend/assets/imagecms/meeting1.jpg',
                'status' => '1',
            ],
            [
                'main_page_id' => $mainPageId,
                'sub_page_id' => $subPageId,
                'user_id' => $userId,
                'name_en' => 'moeys-location-overview',
                'title' => 'ទីតាំងក្រសួងអប់រំ យុវជន និងកីឡា',
                'content' => 'ព័ត៌មានថ្មីៗ គោលនយោបាយ និងសកម្មភាពអប់រំទូទាំងប្រទេស ត្រូវបានធ្វើបច្ចុប្បន្នភាពជាប្រចាំនៅទីស្នាក់ការកណ្តាល។',
                'image' => 'frontend/assets/imagecms/Location.jpg',
                'status' => '1',
            ],
        ];

        foreach ($posts as $post) {
            Post::create($post);
        }
    }
}
