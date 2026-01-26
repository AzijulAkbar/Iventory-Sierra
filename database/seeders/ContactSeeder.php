<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Contact;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $contacts = [
            ['name' => 'Rifan Hidayat', 'type' => 'pengirim', 'category' => 'masuk'],
            ['name' => 'Ridha Rachdhlana', 'type' => 'pengirim', 'category' => 'masuk'],
            ['name' => 'Indra', 'type' => 'penerima', 'category' => 'masuk'],
            ['name' => 'Geusan', 'type' => 'penerima', 'category' => 'masuk'],
            ['name' => 'Indra', 'type' => 'pengirim', 'category' => 'keluar'],
            ['name' => 'Geusan', 'type' => 'pengirim', 'category' => 'keluar'],
            ['name' => 'Koperasi INTI', 'type' => 'penerima', 'category' => 'keluar'],
            ['name' => 'Corporate Secretary', 'type' => 'penerima', 'category' => 'keluar'],
        ];

        foreach ($contacts as $contact) {
            Contact::firstOrCreate($contact);
        }
    }
}
