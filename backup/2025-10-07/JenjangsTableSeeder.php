<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class JenjangsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('jenjangs')->delete();
        
        \DB::table('jenjangs')->insert(array (
            0 => 
            array (
                'id' => 2,
                'uuid' => '5a3979ac-e297-4663-92b4-d8e1664c55d2',
                'nama_jenjang' => 'SD',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:44:35',
                'updated_at' => '2025-07-27 06:44:35',
            ),
            1 => 
            array (
                'id' => 3,
                'uuid' => 'e23a02f1-6681-4cd3-a16a-bdb160290294',
                'nama_jenjang' => 'SMP',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:44:42',
                'updated_at' => '2025-07-27 06:44:42',
            ),
            2 => 
            array (
                'id' => 4,
                'uuid' => '49381c21-9ef0-4c1c-bf68-c0ec9c591f6b',
                'nama_jenjang' => 'SMK',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:44:50',
                'updated_at' => '2025-07-27 06:44:50',
            ),
        ));
        
        
    }
}