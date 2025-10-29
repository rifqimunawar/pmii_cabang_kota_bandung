<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class KategoriArtikelsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('kategori_artikels')->delete();
        
        \DB::table('kategori_artikels')->insert(array (
            0 => 
            array (
                'id' => 1,
                'uuid' => '99c1a0b0-4a15-4a48-8197-968adc7235e9',
                'name' => 'Keislaman',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-10 16:57:45',
                'updated_at' => '2025-10-10 16:57:45',
            ),
            1 => 
            array (
                'id' => 2,
                'uuid' => '53e1d615-e0d4-40a9-8a48-0225a81f87ab',
                'name' => 'Gerakan Mahasiswa',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-10 16:57:53',
                'updated_at' => '2025-10-10 16:57:53',
            ),
        ));
        
        
    }
}