<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $user = User::factory()->create([
            'name' => 'root',
            'email' => 'root@gmail.com',
            'password'=>Hash::make('password'),
            'type' => 'admin',
        ]);

        // User::factory(10)->create();

        $this->call([
            MainPageSeeder::class,
            ContactSeeder::class,
            SubPageSeeder::class,
            RolePermissionSeeder::class,
            SliderSeeder::class,
            PostSeeder::class,
            GallerySeeder::class,
            SettingSeeder::class,
        ]);
    }
}
