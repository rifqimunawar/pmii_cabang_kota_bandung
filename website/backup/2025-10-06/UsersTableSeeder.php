<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('users')->delete();
        
        \DB::table('users')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Damar',
                'username' => 'damar',
                'role_id' => 2,
                'img' => 'profile-default.jpg',
                'email' => 'damar@gmail.com',
                'email_verified_at' => '2025-07-26 08:15:08',
                'password' => '$2y$12$sx9IAwneK9O1eXcO0f68GeZysefEgET1HOlDFxeSM/.6xki7NLN1O',
                'remember_token' => 'fLcSd73TqO0EBusGhTZj0t5eif1JtJmXgIla3nJAq6vkvlkSfBDw7Y4BLzwh',
                'created_by' => 'unknown',
                'updated_by' => 'rifqi',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 08:15:08',
                'updated_at' => '2025-10-05 10:16:06',
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'Rifqi Munawar',
                'username' => 'rifqi',
                'role_id' => 1,
                'img' => 'profile_rifqimunawar20250727044218.jpg',
                'email' => 'rifqi@gmail.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$pNrlbgdoO8fwh4x//LvTU.z4IqcmBLLoeo6fRpSsfhPHmm8efewBC',
                'remember_token' => NULL,
                'created_by' => 'unknown',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:45:59',
                'updated_at' => '2025-07-27 05:59:56',
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'Geiza',
                'username' => 'gaiza',
                'role_id' => 3,
                'img' => 'profile-default.jpg',
                'email' => 'geiza@gmail.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$A82Lm9dPl1YkPRs7pApFied4YU7pkHzoiNSqzRm0dZPALb8EEBKTK',
                'remember_token' => NULL,
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:17:04',
                'updated_at' => '2025-10-05 10:17:04',
            ),
            3 => 
            array (
                'id' => 4,
                'name' => 'Doni123',
                'username' => 'doni123',
                'role_id' => 4,
                'img' => 'profile-default.jpg',
                'email' => 'doni@gmail.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$/pxwMREBF2NLvSQVlVveO.dMZJ7TNosic7EgU0ad6IeBaZxyt2t5y',
                'remember_token' => NULL,
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:17:45',
                'updated_at' => '2025-10-05 10:17:45',
            ),
            4 => 
            array (
                'id' => 5,
                'name' => 'Riki Ramdhan',
                'username' => 'riki123',
                'role_id' => 5,
                'img' => 'profile-default.jpg',
                'email' => 'riki@gmail.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$vnIgu1/QxfhDT5/3ywUYa.Id/3112bGMs2zvkYJNEAqMiwf2INFDq',
                'remember_token' => NULL,
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:18:49',
                'updated_at' => '2025-10-05 10:18:49',
            ),
        ));
        
        
    }
}