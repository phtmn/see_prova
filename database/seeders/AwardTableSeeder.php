<?php

namespace Database\Seeders;

use App\Models\Award;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AwardTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $awards = [
            [
                'award' => 'UPDATE_PROFILE',
                'description' => 'Atualização do perfil',
                'value' => 10,
                'can_reply' => false,
                'created_at' => now()
            ],
            [
                'award' => 'CREATE_STUFF',
                'description' => 'Cadastrou um Bem',
                'value' => 30,
                'can_reply' => true,
                'created_at' => now()
            ],
            [
                'award' => 'INVITE_ACCEPTED',
                'description' => 'Seu convite para virar membro foi aceito',
                'value' => 50,
                'can_reply' => true,
                'created_at' => now()
            ],
        ];

        Award::insert($awards);
    }
}
