<?php

namespace Database\Seeders;

use App\Models\Gallerries;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // យក User ដំបូងគេមកប្រើប្រាស់ (បើមាន)
        $user = User::first();
        $userId = $user ? $user->id : 1;

        $galleries = [
            [
                'user_id' => $userId,
                'title' => 'សកម្មភាពប្រជុំថ្នាក់ដឹកនាំក្រសួង',
                'image' => 'frontend/assets/imagecms/meeting1.jpg',
                'order' => '1',
            ],
            [
                'user_id' => $userId,
                'title' => 'ទិដ្ឋភាពទីតាំងក្រសួងអប់រំ យុវជន និងកីឡា',
                'image' => 'frontend/assets/imagecms/Location.jpg',
                'order' => '2',
            ],
            [
                'user_id' => $userId,
                'title' => 'កម្មវិធីសិក្សា និងបណ្តុះបណ្តាលមន្ត្រី',
                'image' => 'frontend/assets/imagecms/study.jpg',
                'order' => '3',
            ],
            [
                'user_id' => $userId,
                'title' => 'សិក្ខាសាលាស្តីពីការអភិវឌ្ឍប្រព័ន្ធ HRMIS',
                'image' => 'frontend/assets/imagecms/picture/pic1.jpg',
                'order' => '4',
            ],
            [
                'user_id' => $userId,
                'title' => 'កិច្ចប្រជុំពិភាក្សាការងាររដ្ឋបាល',
                'image' => 'frontend/assets/imagecms/picture/pic2.jpg',
                'order' => '5',
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallerries::create($gallery);
        }
    }
}
