<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class KomisariatsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('komisariats')->delete();
        
        \DB::table('komisariats')->insert(array (
            0 => 
            array (
                'id' => 1,
                'uuid' => '48b6c1a6-b96f-4f7d-9229-6965900af2fb',
                'nama_komisariat' => 'Uninus',
                'kampus' => 'Universitas Islam Nusantara',
                'status_lembaga_id' => 1,
                'created_by' => 'rifqi',
                'updated_by' => 'rifqi',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:33:32',
                'updated_at' => '2025-10-07 09:16:41',
            ),
            1 => 
            array (
                'id' => 2,
                'uuid' => '8e41a6db-14c1-44bd-8ed1-ef93b14acb11',
                'nama_komisariat' => 'Mahbub Djunaidi',
                'kampus' => 'IWU',
                'status_lembaga_id' => NULL,
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => 'rifqi',
                'deleted_at' => '2025-10-05 21:36:25',
                'created_at' => '2025-10-05 21:35:35',
                'updated_at' => '2025-10-05 21:36:25',
            ),
            2 => 
            array (
                'id' => 3,
                'uuid' => '31a89da7-409c-40b0-854a-43e3233acb46',
                'nama_komisariat' => 'Algoritmi',
                'kampus' => 'STMIK Amik Bandung',
                'status_lembaga_id' => 1,
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-08 06:59:06',
                'updated_at' => '2025-10-08 06:59:06',
            ),
        ));
        
        
    }
}