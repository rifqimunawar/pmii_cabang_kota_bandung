<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RolesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('roles')->delete();
        
        \DB::table('roles')->insert(array (
            0 => 
            array (
                'id' => 1,
                'role_name' => 'IT PMII Cabang',
                'created_by' => 'admin',
                'updated_by' => 'rifqi',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:17:51',
                'updated_at' => '2025-10-05 10:19:13',
            ),
            1 => 
            array (
                'id' => 2,
                'role_name' => 'Anggota Kader',
                'created_by' => 'admin',
                'updated_by' => 'rifqi',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:18:08',
                'updated_at' => '2025-10-05 10:04:05',
            ),
            2 => 
            array (
                'id' => 3,
                'role_name' => 'Pengurus Rayon',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:04:17',
                'updated_at' => '2025-10-05 10:04:17',
            ),
            3 => 
            array (
                'id' => 4,
                'role_name' => 'Pengurus Komisariat',
                'created_by' => 'rifqi',
                'updated_by' => 'rifqi',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:04:27',
                'updated_at' => '2025-10-05 10:04:37',
            ),
            4 => 
            array (
                'id' => 5,
                'role_name' => 'Pengurus Cabang',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:04:47',
                'updated_at' => '2025-10-05 10:04:47',
            ),
        ));
        
        
    }
}