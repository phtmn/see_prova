<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProfileTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $profile = [
            [
                'user_id' => 1,
                'bio' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis nam temporibus rem, corporis dolor expedita, animi enim ullam laudantium porro',
                'avatar' => null,
                'phone' => '5583999679470',
                'address_zipcode' => '58300290',
                'address_street' => 'Rua tal',
                'address_number' => '255 ',
                'address_state' => 'Pharahyba',
                'address_city' => 'João Pessoa',
                'address_district' => 'Centro',
            ]
        ];

        Profile::insert($profile);
    }
}
