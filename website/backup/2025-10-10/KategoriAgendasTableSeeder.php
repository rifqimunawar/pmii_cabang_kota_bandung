<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class KategoriAgendasTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('kategori_agendas')->delete();
        
        \DB::table('kategori_agendas')->insert(array (
            0 => 
            array (
                'id' => 1,
                'uuid' => '41627e2c-d53c-40f8-b93e-214da2bf4806',
                'nama_kategori' => 'Formal',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => 'rifqi',
                'deleted_at' => '2025-10-05 21:45:49',
                'created_at' => '2025-10-05 21:44:02',
                'updated_at' => '2025-10-05 21:45:49',
            ),
            1 => 
            array (
                'id' => 2,
                'uuid' => '9642892e-39f4-4f5c-9cd5-8b518b38675e',
                'nama_kategori' => 'Formal',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:44:42',
                'updated_at' => '2025-10-05 21:44:42',
            ),
            2 => 
            array (
                'id' => 3,
                'uuid' => '23bb5010-0914-47e4-b168-6364af14986b',
                'nama_kategori' => 'Non-Formal',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:46:01',
                'updated_at' => '2025-10-05 21:46:01',
            ),
            3 => 
            array (
                'id' => 4,
                'uuid' => '264b88dd-f3c2-4494-9b6f-e02a64e7503d',
                'nama_kategori' => 'Informal',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:46:15',
                'updated_at' => '2025-10-05 21:46:15',
            ),
        ));
        
        
    }
}