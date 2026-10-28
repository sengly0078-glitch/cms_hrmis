<?php

namespace Database\Seeders;

use App\Models\Slider;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // យក ID របស់ User ដំបូង (ឧទាហរណ៍ root user) ដើម្បីយកមកដាក់ user_id
        $user = User::first();
        $userId = $user ? $user->id : 1;

        $sliders = [
            [
                'user_id' => $userId,
                'title' => 'ការធ្វើបច្ចុប្បន្នកម្មទិន្នន័យក្នុងប្រព័ន្ធHRMIS',
                'description' => 'ការធ្វើបច្ចុប្បន្នកម្មទិន្នន័យក្នុងប្រព័ន្ធ HRMIS គឺការកែតម្រូវ និងអាប់ដេតព័ត៌មានមន្ត្រីរាជការឱ្យបានត្រឹមត្រូវនិងទាន់សម័យ ដើម្បីធានាប្រសិទ្ធភាពក្នុងការគ្រប់គ្រងរដ្ឋបាលសាធារណៈ។',
                'image' => 'frontend/assets/imagecms/picture/pic1.jpg', // អ្នកអាចដាក់ឈ្មោះរូបភាពដែលមានស្រាប់ក្នុង public/images/sliders
                'order' => 1,
                'status' => 1,
            ],
            [
                'user_id' => $userId,
                'title' => 'ទិដ្ឋភាពខាងមុខនៃក្រសួងអប់រំ យុវជន និងកីឡា (MoEYS)',
                'description' => 'អាគាររចនាប័ទ្មអាណានិគមបារាំងពណ៌លឿងដ៏ស្រស់ស្អាត ដែលជាទីស្នាក់ការកណ្តាលរបស់ក្រសួងអប់រំ យុវជន និងកីឡា ក្នុងរាជធានីភ្នំពេញ ជាមួយនឹងទង់ជាតិកម្ពុជាបក់រលួច និងទិដ្ឋភាពចរាចរណ៍តាមដងផ្លូវនៅខាងមុខ។',
                'image' => 'frontend/assets/imagecms/Location.jpg',
                'order' => 2,
                'status' => 1,
            ],
            [
                'user_id' => $userId,
                'title' => 'កម្មវិធីអង្គវិបស្សនា បូកសរុបលទ្ធផលការងារ ឆ្នាំ២០២៤ និងលើកទិសដៅការងារបន្ត ឆ្នាំ២០២៥ របស់អគ្គលេខាធិការដ្ឋាន ក្រសួងអប់រំ យុវជន និងកីឡា',
                'description' => 'របាយការណ៍វឌ្ឍនភាព និងទិសដៅការងារបន្តសម្រាប់ក្រសួងស្ថាប័ន។',
                'image' => 'frontend/assets/imagecms/slide1.jpg',
                'order' => 3,
                'status' => 1,
            ],
        ];

        foreach ($sliders as $slider) {
            Slider::create($slider);
        }
    }
}
