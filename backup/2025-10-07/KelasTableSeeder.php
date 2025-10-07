<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class KelasTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('kelas')->delete();
        
        \DB::table('kelas')->insert(array (
            0 => 
            array (
                'id' => 1,
                'uuid' => 'ffed67ee-56de-4a8d-a5a5-2bf1fc59aa54',
                'kelas' => 'I',
                'jurusan_id' => '1',
                'jenjang_id' => NULL,
                'created_by' => 'rifqi',
                'updated_by' => 'rifqi',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:56:10',
                'updated_at' => '2025-07-27 11:01:09',
            ),
            1 => 
            array (
                'id' => 2,
                'uuid' => '532919aa-af7c-4c4e-953a-e9d0b9dd0392',
                'kelas' => '2',
                'jurusan_id' => NULL,
                'jenjang_id' => '2',
                'created_by' => 'rifqi',
                'updated_by' => 'rifqi',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:56:30',
                'updated_at' => '2025-07-27 11:05:04',
            ),
        ));
        
        
    }
}