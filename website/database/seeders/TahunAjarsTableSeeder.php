<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class TahunAjarsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('tahun_ajars')->delete();
        
        \DB::table('tahun_ajars')->insert(array (
            0 => 
            array (
                'id' => 1,
                'uuid' => 'e349386e-72ff-4058-b523-b864c3f9cd9d',
                'tahun' => '2025/2026',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:57:05',
                'updated_at' => '2025-07-27 06:57:05',
            ),
        ));
        
        
    }
}