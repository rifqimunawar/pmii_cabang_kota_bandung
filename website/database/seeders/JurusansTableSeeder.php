<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class JurusansTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('jurusans')->delete();
        
        \DB::table('jurusans')->insert(array (
            0 => 
            array (
                'id' => 1,
                'uuid' => '00751e9d-05ce-4634-8b26-1a5a97f0174d',
                'jurusan' => 'Sastra Ekonomi',
                'created_by' => 'rifqi',
                'updated_by' => 'rifqi',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:31:20',
                'updated_at' => '2025-07-27 10:31:39',
            ),
        ));
        
        
    }
}