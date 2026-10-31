<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Optional: Get the first user ID, or fallback to 1 if no users exist
        $userId = User::first()?->id ?? 1;

        Setting::create([
            'user_id' => $userId,
            'name_kh' => 'អគ្គលេខាធិការដ្ឋាននាយកដ្ឋានធនធានមនុស្ស',
            'name_en' => 'Department Of Human Resources',
            'logo' => 'frontend/assets/imagecms/MEoys.png',
            'address_kh' => 'រាជធានីភ្នំពេញ, ប្រទេសកម្ពុជា',
            'address_en' => 'Phnom Penh, Cambodia',
            'phone' => '+855 12 345 678',
            'email' => 'phalveasna50@gmail.com',
            'facebook' => 'https://web.facebook.com/profile.php?id=61569538376239&sk=about',
        ]);
    }
}
