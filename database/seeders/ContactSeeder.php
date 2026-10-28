<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contacts = [
            [
                'user_id' => 1,
                'name' => 'Sok San',
                'email' => 'soksan@example.com',
                'message' => 'ជំរាបសួរ! ខ្ញុំចង់សាកសួរព័ត៌មានបន្ថែមអំពីសេវាកម្មរបស់ក្រសួង។',
                'status' => 'unread',
            ],
            [
                'user_id' => 1,
                'name' => 'Jane Smith',
                'email' => 'janesmith@gmail.com',
                'message' => 'Could you please provide more information regarding your HR policies?',
                'status' => 'unread',
            ]
        ];
        foreach ($contacts as $contact) {
            Contact::create($contact);
        }
    }
}
