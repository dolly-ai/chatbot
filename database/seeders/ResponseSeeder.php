<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ResponseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('responses')->insert([
            ['question' => 'halo', 'answer' => 'Halo! Ada yang bisa saya bantu?'],
            ['question' => 'apa kabar', 'answer' => 'Saya adalah bot, saya selalu baik! Terima kasih sudah bertanya.'],
            ['question' => 'siapa kamu', 'answer' => 'Saya adalah chatbot sederhana yang dibuat dengan Laravel.'],
            ['question' => 'terima kasih', 'answer' => 'Sama-sama! Senang bisa membantu.'],
            ['question' => 'selamat tinggal', 'answer' => 'Sampai jumpa lagi! Semoga harimu menyenangkan.'],
        ]);
    }
}
