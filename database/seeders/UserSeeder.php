<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Insert some stuff
        DB::table('users')->insert(
            [
                'id' => 1,
                'firstname' => 'John',
                'lastname' => 'Doe',
                'username' => 'John Doe',
                'email' => 'admin@domain.com',
                'password' => '$2y$10$zbynRImc/7HkO8r7nwlbBe8R1y2ORpl7sgmerr1WE4FgVZnWT5X9W', // admin@domain.com
                'avatar' => 'no_avatar.png',
                'phone' => '0123456789',
                'role_id' => 1,
                'statut' => 1,
                'is_all_warehouses' => 1,
                'record_view' => 1,
            ]
        );
    }
}
